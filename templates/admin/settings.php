<?php
/**
 * Settings Admin View.
 *
 * @package DynamicThemeBuilder
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var array $settings */
?>
<div class="wrap dtb-wrap">
	<div class="dtb-header">
		<div class="dtb-header__inner">
			<div class="dtb-header__title">
				<span class="dtb-logo">⚡</span>
				<h1><?php esc_html_e( 'Settings', 'dynamic-theme-builder' ); ?></h1>
			</div>
		</div>
	</div>

	<form method="POST" action="" class="dtb-settings-form">
		<?php wp_nonce_field( 'dtb_save_settings', 'dtb_settings_nonce' ); ?>

		<div class="dtb-settings-grid">

			<!-- Widgets Settings -->
			<div class="dtb-card">
				<div class="dtb-card__header">
					<h3><?php esc_html_e( '🧩 Elementor Widgets', 'dynamic-theme-builder' ); ?></h3>
				</div>
				<div class="dtb-card__body">
					<label class="dtb-toggle">
						<input type="checkbox" name="enable_widgets" value="1" <?php checked( $settings['enable_widgets'], true ); ?>>
						<span class="dtb-toggle__slider"></span>
						<span class="dtb-toggle__label"><?php esc_html_e( 'Enable Dynamic Widgets', 'dynamic-theme-builder' ); ?></span>
					</label>
					<p class="dtb-field-desc"><?php esc_html_e( 'Register all DTB dynamic widgets in the Elementor editor panel.', 'dynamic-theme-builder' ); ?></p>
				</div>
			</div>

			<!-- Dynamic Tags Settings -->
			<div class="dtb-card">
				<div class="dtb-card__header">
					<h3><?php esc_html_e( '🏷️ Dynamic Tags', 'dynamic-theme-builder' ); ?></h3>
				</div>
				<div class="dtb-card__body">
					<label class="dtb-toggle">
						<input type="checkbox" name="enable_dynamic_tags" value="1" <?php checked( $settings['enable_dynamic_tags'], true ); ?>>
						<span class="dtb-toggle__slider"></span>
						<span class="dtb-toggle__label"><?php esc_html_e( 'Enable Dynamic Tags', 'dynamic-theme-builder' ); ?></span>
					</label>
					<p class="dtb-field-desc"><?php esc_html_e( 'Register all DTB dynamic tags for use in Elementor controls.', 'dynamic-theme-builder' ); ?></p>
				</div>
			</div>

			<!-- Performance Settings -->
			<div class="dtb-card">
				<div class="dtb-card__header">
					<h3><?php esc_html_e( '⚡ Performance', 'dynamic-theme-builder' ); ?></h3>
				</div>
				<div class="dtb-card__body">
					<label class="dtb-toggle">
						<input type="checkbox" name="performance_mode" value="1" <?php checked( $settings['performance_mode'], true ); ?>>
						<span class="dtb-toggle__slider"></span>
						<span class="dtb-toggle__label"><?php esc_html_e( 'Performance Mode', 'dynamic-theme-builder' ); ?></span>
					</label>
					<p class="dtb-field-desc"><?php esc_html_e( 'Load plugin assets only on pages where templates are active.', 'dynamic-theme-builder' ); ?></p>

					<div class="dtb-field-row">
						<label for="cache_duration"><?php esc_html_e( 'Cache Duration (seconds)', 'dynamic-theme-builder' ); ?></label>
						<input type="number" id="cache_duration" name="cache_duration"
							value="<?php echo esc_attr( $settings['cache_duration'] ); ?>"
							min="0" max="86400" class="small-text">
						<p class="dtb-field-desc"><?php esc_html_e( 'How long to cache template resolution results. Set 0 to disable.', 'dynamic-theme-builder' ); ?></p>
					</div>
				</div>
			</div>

			<!-- Debug Settings -->
			<div class="dtb-card">
				<div class="dtb-card__header">
					<h3><?php esc_html_e( '🐛 Debug', 'dynamic-theme-builder' ); ?></h3>
				</div>
				<div class="dtb-card__body">
					<label class="dtb-toggle">
						<input type="checkbox" name="debug_mode" value="1" <?php checked( $settings['debug_mode'], true ); ?>>
						<span class="dtb-toggle__slider"></span>
						<span class="dtb-toggle__label"><?php esc_html_e( 'Debug Mode', 'dynamic-theme-builder' ); ?></span>
					</label>
					<p class="dtb-field-desc"><?php esc_html_e( 'Write debug messages to the WordPress error log (requires WP_DEBUG_LOG).', 'dynamic-theme-builder' ); ?></p>
				</div>
			</div>

		</div>

		<div class="dtb-settings-footer">
			<button type="submit" class="dtb-btn dtb-btn--primary">
				<span class="dashicons dashicons-saved"></span>
				<?php esc_html_e( 'Save Settings', 'dynamic-theme-builder' ); ?>
			</button>
		</div>
	</form>

	<!-- Plugin Info -->
	<div class="dtb-plugin-info">
		<p>
			<?php
			printf(
				/* translators: %s: Plugin version */
				esc_html__( 'Dynamic Theme Builder for Elementor Free — Version %s', 'dynamic-theme-builder' ),
				esc_html( DTB_VERSION )
			);
			?>
		</p>
	</div>
</div>
