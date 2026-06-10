<?php
/**
 * Frontend Template Shim.
 *
 * This file is loaded instead of the active theme's template when
 * a DTB template override is active. It calls get_header()/get_footer()
 * from the active theme so theme chrome is preserved, then renders
 * the DTB Elementor template in the content area.
 *
 * @package DynamicThemeBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/**
 * Retrieve the renderer instance from the plugin.
 *
 * @var \DynamicThemeBuilder\Frontend\TemplateRenderer $renderer
 */
$renderer = \DynamicThemeBuilder\Plugin::instance()->get( 'frontend' );

// The renderer is actually on the Frontend service; retrieve the renderer object.
// We store the active template ID in a global for the shim to retrieve.
if ( ! empty( $GLOBALS['dtb_active_template_id'] ) ) {
	$template_renderer = new \DynamicThemeBuilder\Frontend\TemplateRenderer();
	$template_renderer->set_active_template( (int) $GLOBALS['dtb_active_template_id'] );
	$template_renderer->render();
}

get_footer();
