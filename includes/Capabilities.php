<?php
/**
 * Custom Capabilities for Dynamic Theme Builder.
 *
 * @package DynamicThemeBuilder\Includes
 */

namespace DynamicThemeBuilder\Includes;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Capabilities
 *
 * Adds and manages custom capabilities for the plugin's CPT.
 */
class Capabilities {

	/**
	 * The capabilities to add to the administrator role.
	 *
	 * @var array<string>
	 */
	private array $caps = array(
		'edit_dtb_templates',
		'edit_others_dtb_templates',
		'publish_dtb_templates',
		'read_private_dtb_templates',
		'delete_dtb_templates',
		'delete_private_dtb_templates',
		'delete_published_dtb_templates',
		'delete_others_dtb_templates',
		'edit_private_dtb_templates',
		'edit_published_dtb_templates',
		'create_dtb_templates',
	);

	/**
	 * Add capabilities to administrator and editor roles.
	 *
	 * @return void
	 */
	public function add_capabilities(): void {
		$roles = array( 'administrator', 'editor' );

		foreach ( $roles as $role_slug ) {
			$role = get_role( $role_slug );
			if ( ! $role instanceof \WP_Role ) {
				continue;
			}

			foreach ( $this->caps as $cap ) {
				if ( ! $role->has_cap( $cap ) ) {
					$role->add_cap( $cap );
				}
			}
		}
	}

	/**
	 * Remove capabilities from all roles. Called on uninstall.
	 *
	 * @return void
	 */
	public static function remove_capabilities(): void {
		$all_roles = wp_roles()->role_objects;

		foreach ( $all_roles as $role ) {
			foreach (
				array(
					'edit_dtb_templates',
					'edit_others_dtb_templates',
					'publish_dtb_templates',
					'read_private_dtb_templates',
					'delete_dtb_templates',
					'delete_private_dtb_templates',
					'delete_published_dtb_templates',
					'delete_others_dtb_templates',
					'edit_private_dtb_templates',
					'edit_published_dtb_templates',
					'create_dtb_templates',
				) as $cap
			) {
				$role->remove_cap( $cap );
			}
		}
	}
}
