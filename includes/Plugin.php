<?php
/**
 * Core Plugin Singleton.
 *
 * @package DynamicThemeBuilder
 */

namespace DynamicThemeBuilder;

use DynamicThemeBuilder\Includes\PostTypes;
use DynamicThemeBuilder\Includes\Capabilities;
use DynamicThemeBuilder\Includes\i18n;
use DynamicThemeBuilder\Admin\Admin;
use DynamicThemeBuilder\Frontend\Frontend;
use DynamicThemeBuilder\Conditions\ConditionsManager;
use DynamicThemeBuilder\Widgets\WidgetsLoader;
use DynamicThemeBuilder\DynamicTags\TagsLoader;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Plugin
 *
 * The core plugin singleton. Bootstraps all components via the service container.
 */
final class Plugin {

	/**
	 * Plugin instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * Service container.
	 *
	 * @var ServiceContainer
	 */
	private ServiceContainer $container;

	/**
	 * Hook loader.
	 *
	 * @var Loader
	 */
	private Loader $loader;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	public string $version = DTB_VERSION;

	/**
	 * Get or create the plugin instance.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Private constructor — use instance() instead.
	 */
	private function __construct() {
		$this->container = new ServiceContainer();
		$this->loader    = new Loader();

		$this->register_services();
		$this->define_hooks();
		$this->loader->run();
	}

	/**
	 * Register all plugin services into the container.
	 *
	 * @return void
	 */
	private function register_services(): void {
		// Core services.
		$this->container->singleton( 'post_types', fn() => new PostTypes() );
		$this->container->singleton( 'capabilities', fn() => new Capabilities() );
		$this->container->singleton( 'i18n', fn() => new i18n() );

		// Conditions system.
		$this->container->singleton( 'conditions', fn( $c ) => new ConditionsManager() );

		// Admin services.
		if ( is_admin() ) {
			$this->container->singleton( 'admin', fn( $c ) => new Admin( $c->make( 'conditions' ) ) );
		}

		// Frontend services.
		$this->container->singleton( 'frontend', fn( $c ) => new Frontend( $c->make( 'conditions' ) ) );

		// Elementor widgets.
		$this->container->singleton( 'widgets', fn() => new WidgetsLoader() );

		// Elementor dynamic tags.
		$this->container->singleton( 'dynamic_tags', fn() => new TagsLoader() );
	}

	/**
	 * Register all hooks through the Loader.
	 *
	 * @return void
	 */
	private function define_hooks(): void {
		// i18n.
		$i18n = $this->container->make( 'i18n' );
		$this->loader->add_action( 'init', $i18n, 'load_plugin_textdomain' );

		// Post types.
		$post_types = $this->container->make( 'post_types' );
		$this->loader->add_action( 'init', $post_types, 'register' );

		// Capabilities.
		$caps = $this->container->make( 'capabilities' );
		$this->loader->add_action( 'init', $caps, 'add_capabilities' );

		// Admin.
		if ( is_admin() ) {
			$admin = $this->container->make( 'admin' );
			$this->loader->add_action( 'admin_init', $admin, 'handle_admin_init' );
			$this->loader->add_action( 'admin_menu', $admin, 'add_menu_pages' );
			$this->loader->add_action( 'admin_enqueue_scripts', $admin, 'enqueue_assets' );
			$this->loader->add_action( 'wp_ajax_dtb_save_conditions', $admin, 'handle_save_conditions_ajax' );
			$this->loader->add_action( 'wp_ajax_dtb_duplicate_template', $admin, 'handle_duplicate_ajax' );
			$this->loader->add_action( 'wp_ajax_dtb_delete_template', $admin, 'handle_delete_ajax' );
			$this->loader->add_action( 'wp_ajax_dtb_export_template', $admin, 'handle_export_ajax' );
			$this->loader->add_action( 'wp_ajax_dtb_import_template', $admin, 'handle_import_ajax' );
			$this->loader->add_action( 'wp_ajax_dtb_search_posts', $admin, 'handle_search_posts_ajax' );
			$this->loader->add_filter( 'plugin_action_links_' . DTB_PLUGIN_BASENAME, $admin, 'plugin_action_links' );
			// "Edit with Elementor" row action on the template list table.
			$this->loader->add_filter( 'post_row_actions', $admin, 'add_elementor_edit_link', 10, 2 );
		}

		// Frontend.
		$frontend = $this->container->make( 'frontend' );
		$this->loader->add_filter( 'template_include', $frontend, 'template_include', 99 );
		$this->loader->add_action( 'wp_enqueue_scripts', $frontend, 'enqueue_assets' );
		$this->loader->add_filter( 'body_class', $frontend, 'body_class', 10, 2 );

		// Elementor: register DTB panel widget category BEFORE widgets load.
		$widgets_loader = $this->container->make( 'widgets' );
		// 0 accepted args — our register_category() falls back to the Elementor singleton internally.
		$this->loader->add_action( 'elementor/elements/categories_registered', $widgets_loader, 'register_category', 10, 0 );

		// Elementor 3.5+ widget registration hook.
		$this->loader->add_action( 'elementor/widgets/register', $widgets_loader, 'register_widgets', 10, 1 );

		// Elementor < 3.5 backward-compatibility hook.
		$this->loader->add_action( 'elementor/widgets/widgets_registered', $widgets_loader, 'register_widgets', 10, 1 );

		// Elementor dynamic tags.
		$this->loader->add_action( 'elementor/dynamic_tags/register', $this->container->make( 'dynamic_tags' ), 'register_tags', 10, 1 );

		// Elementor editor preview.
		add_action( 'wp_loaded', array( 'DynamicThemeBuilder\Frontend\PreviewHandler', 'setup' ) );
		$this->loader->add_action( 'elementor/preview/enqueue_scripts', $frontend, 'enqueue_editor_assets' );
		$this->loader->add_action( 'elementor/editor/before_enqueue_scripts', $frontend, 'enqueue_editor_panel_assets' );

		// Elementor document preview settings.
		$this->loader->add_action( 'elementor/documents/register_controls', $this, 'register_document_controls', 10, 1 );
	}

	/**
	 * Register custom preview settings for DTB templates in the Elementor document settings.
	 *
	 * @param \Elementor\Core\DocumentTypes\PageBase $document The document instance.
	 * @return void
	 */
	public function register_document_controls( $document ): void {
		if ( ! $document instanceof \Elementor\Core\DocumentTypes\PageBase ) {
			return;
		}

		$post_type = get_post_type( $document->get_main_id() );
		if ( 'dtb_template' !== $post_type ) {
			return;
		}

		// Only query posts and register controls inside the Elementor editor, its preview, or Elementor AJAX requests.
		$is_elementor_editor = isset( $_GET['elementor-preview'] ) || ( is_admin() && isset( $_GET['action'] ) && 'elementor' === $_GET['action'] );
		$is_elementor_ajax   = ( defined( 'DOING_AJAX' ) && DOING_AJAX && isset( $_POST['action'] ) && strpos( $_POST['action'], 'elementor' ) !== false );

		if ( ! $is_elementor_editor && ! $is_elementor_ajax ) {
			return;
		}

		// Build preview options from recent posts, pages, and custom post types.
		$options = array(
			'' => __( 'Select Post...', 'dynamic-theme-builder' ),
		);

		// Fetch recent posts.
		$recent_posts = get_posts(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 20,
				'post_status'    => 'publish',
			)
		);
		foreach ( $recent_posts as $p ) {
			$options[ $p->ID ] = sprintf( '%s: %s', __( 'Post', 'dynamic-theme-builder' ), $p->post_title ?: __( '(no title)', 'dynamic-theme-builder' ) );
		}

		// Fetch recent pages.
		$recent_pages = get_posts(
			array(
				'post_type'      => 'page',
				'posts_per_page' => 20,
				'post_status'    => 'publish',
			)
		);
		foreach ( $recent_pages as $p ) {
			$options[ $p->ID ] = sprintf( '%s: %s', __( 'Page', 'dynamic-theme-builder' ), $p->post_title ?: __( '(no title)', 'dynamic-theme-builder' ) );
		}

		// Fetch CPTs.
		$post_types = get_post_types( array( 'public' => true, '_builtin' => false ), 'objects' );
		foreach ( $post_types as $pt_slug => $pt_obj ) {
			if ( 'dtb_template' === $pt_slug ) {
				continue;
			}
			$cpt_posts = get_posts(
				array(
					'post_type'      => $pt_slug,
					'posts_per_page' => 10,
					'post_status'    => 'publish',
				)
			);
			foreach ( $cpt_posts as $p ) {
				$pt_label = ! empty( $pt_obj->labels->singular_name ) ? $pt_obj->labels->singular_name : $pt_obj->label;
				$options[ $p->ID ] = sprintf( '%s: %s', $pt_label, $p->post_title ?: __( '(no title)', 'dynamic-theme-builder' ) );
			}
		}

		$document->start_controls_section(
			'dtb_preview_settings_section',
			array(
				'label' => __( '⚡ DTB Preview Settings', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
			)
		);

		$document->add_control(
			'dtb_preview_post_id',
			array(
				'label'       => __( 'Preview Post/Page', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => $options,
				'default'     => '',
				'description' => __( 'Choose a post or page to populate dynamic widget data while editing this template.', 'dynamic-theme-builder' ),
			)
		);

		$document->add_control(
			'dtb_preview_custom_id',
			array(
				'label'       => __( 'Or Enter Custom Post ID', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'Override the dropdown by typing any specific post or page ID directly.', 'dynamic-theme-builder' ),
			)
		);

		$document->end_controls_section();
	}

	/**
	 * Get a service from the container.
	 *
	 * @param string $id Service identifier.
	 * @return object
	 */
	public function get( string $id ): object {
		return $this->container->make( $id );
	}

	/**
	 * Prevent cloning of singleton.
	 */
	private function __clone() {}

	/**
	 * Prevent deserialization of singleton.
	 *
	 * @throws \RuntimeException Always.
	 */
	public function __wakeup(): void {
		throw new \RuntimeException( 'Cannot unserialize a singleton.' );
	}
}
