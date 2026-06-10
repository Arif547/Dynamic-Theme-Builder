<?php
/**
 * Tools Admin View — Import / Export.
 *
 * @package DynamicThemeBuilder
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var array|string $message */
?>
<div class="wrap dtb-wrap">
	<div class="dtb-header">
		<div class="dtb-header__inner">
			<div class="dtb-header__title">
				<span class="dtb-logo">⚡</span>
				<h1><?php esc_html_e( 'Tools', 'dynamic-theme-builder' ); ?></h1>
			</div>
		</div>
	</div>

	<?php if ( ! empty( $message ) && is_array( $message ) ) : ?>
		<div class="notice notice-<?php echo esc_attr( $message['type'] ); ?> is-dismissible">
			<p><?php echo esc_html( $message['text'] ); ?></p>
		</div>
	<?php endif; ?>

	<div class="dtb-tools-grid">

		<!-- Export Templates -->
		<div class="dtb-card">
			<div class="dtb-card__header">
				<h3><?php esc_html_e( '📤 Export Templates', 'dynamic-theme-builder' ); ?></h3>
				<p class="dtb-card__desc"><?php esc_html_e( 'Download any template as a JSON file to import it on another site.', 'dynamic-theme-builder' ); ?></p>
			</div>
			<div class="dtb-card__body">
				<?php
				$templates = \DynamicThemeBuilder\Includes\Helpers::get_templates();
				$types     = \DynamicThemeBuilder\Includes\PostTypes::get_template_types();
				?>
				<?php if ( ! empty( $templates ) ) : ?>
					<div class="dtb-export-list">
						<?php foreach ( $templates as $tpl ) : ?>
							<?php
							$type_slug  = get_post_meta( $tpl->ID, '_dtb_template_type', true );
							$type_label = $types[ $type_slug ] ?? __( 'Unknown', 'dynamic-theme-builder' );
							?>
							<div class="dtb-export-item">
								<div>
									<strong><?php echo esc_html( $tpl->post_title ); ?></strong>
									<span class="dtb-badge dtb-badge--type"><?php echo esc_html( $type_label ); ?></span>
								</div>
								<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=dtb_export_template&template_id=' . $tpl->ID . '&nonce=' . wp_create_nonce( 'dtb_admin_nonce' ) ) ); ?>"
									class="dtb-btn dtb-btn--sm dtb-btn--outline">
									<span class="dashicons dashicons-download"></span>
									<?php esc_html_e( 'Export', 'dynamic-theme-builder' ); ?>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="dtb-empty-text"><?php esc_html_e( 'No templates found. Create a template first.', 'dynamic-theme-builder' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Import Templates -->
		<div class="dtb-card">
			<div class="dtb-card__header">
				<h3><?php esc_html_e( '📥 Import Template', 'dynamic-theme-builder' ); ?></h3>
				<p class="dtb-card__desc"><?php esc_html_e( 'Import a previously exported JSON template file.', 'dynamic-theme-builder' ); ?></p>
			</div>
			<div class="dtb-card__body">
				<form method="POST" action="" enctype="multipart/form-data">
					<?php wp_nonce_field( 'dtb_import_template', 'dtb_import_nonce' ); ?>
					<div class="dtb-file-upload">
						<label for="import_file" class="dtb-file-label">
							<span class="dashicons dashicons-upload"></span>
							<?php esc_html_e( 'Choose JSON File', 'dynamic-theme-builder' ); ?>
						</label>
						<input type="file" id="import_file" name="import_file" accept=".json" required>
						<span class="dtb-file-name" id="dtb-file-name"><?php esc_html_e( 'No file chosen', 'dynamic-theme-builder' ); ?></span>
					</div>
					<button type="submit" class="dtb-btn dtb-btn--primary">
						<span class="dashicons dashicons-upload"></span>
						<?php esc_html_e( 'Import Template', 'dynamic-theme-builder' ); ?>
					</button>
				</form>
			</div>
		</div>

		<!-- Clear Cache -->
		<div class="dtb-card">
			<div class="dtb-card__header">
				<h3><?php esc_html_e( '🗑️ Clear Cache', 'dynamic-theme-builder' ); ?></h3>
				<p class="dtb-card__desc"><?php esc_html_e( 'Clear all template resolution caches. Use if templates are not updating.', 'dynamic-theme-builder' ); ?></p>
			</div>
			<div class="dtb-card__body">
				<form method="POST" action="">
					<?php wp_nonce_field( 'dtb_clear_cache', 'dtb_clear_cache_nonce' ); ?>
					<button type="submit" class="dtb-btn dtb-btn--secondary">
						<span class="dashicons dashicons-update"></span>
						<?php esc_html_e( 'Clear All Caches', 'dynamic-theme-builder' ); ?>
					</button>
				</form>
			</div>
		</div>

	</div>
</div>
