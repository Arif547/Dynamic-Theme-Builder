<?php
/**
 * Template List Admin View.
 *
 * Variables available:
 *  - $templates  array  Raw WP_Post[] of all dtb_template posts.
 *  - $types      array  Template type slug => label map.
 *
 * @package DynamicThemeBuilder
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var \WP_Post[] $templates */
/** @var array $types */

$template_manager = new \DynamicThemeBuilder\Admin\TemplateManager(
	new \DynamicThemeBuilder\Conditions\ConditionsManager()
);
$templates_data = $template_manager->get_templates_with_meta();
?>
<div class="wrap dtb-wrap">
	<div class="dtb-header">
		<div class="dtb-header__inner">
			<div class="dtb-header__title">
				<span class="dtb-logo">⚡</span>
				<h1><?php esc_html_e( 'Theme Builder', 'dynamic-theme-builder' ); ?></h1>
				<span class="dtb-badge"><?php esc_html_e( 'for Elementor Free', 'dynamic-theme-builder' ); ?></span>
			</div>
			<button class="dtb-btn dtb-btn--primary" id="dtb-open-new-template">
				<span class="dashicons dashicons-plus-alt"></span>
				<?php esc_html_e( 'New Template', 'dynamic-theme-builder' ); ?>
			</button>
		</div>
	</div>

	<?php if ( isset( $_GET['created'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Template created successfully.', 'dynamic-theme-builder' ); ?></p>
		</div>
	<?php endif; ?>

	<!-- New Template Modal -->
	<div class="dtb-modal" id="dtb-new-template-modal" role="dialog" aria-modal="true" aria-labelledby="dtb-modal-title" style="display:none;">
		<div class="dtb-modal__backdrop"></div>
		<div class="dtb-modal__box">
			<div class="dtb-modal__header">
				<h2 id="dtb-modal-title"><?php esc_html_e( 'Create New Template', 'dynamic-theme-builder' ); ?></h2>
				<button class="dtb-modal__close" aria-label="<?php esc_attr_e( 'Close', 'dynamic-theme-builder' ); ?>">&times;</button>
			</div>
			<form method="POST" action="" class="dtb-modal__body">
				<?php wp_nonce_field( 'dtb_create_template', 'dtb_create_nonce' ); ?>
				<input type="hidden" name="dtb_create_template" value="1">

				<div class="dtb-form-group">
					<label for="template_type"><?php esc_html_e( 'Template Type', 'dynamic-theme-builder' ); ?></label>
					<div class="dtb-type-grid" id="dtb-type-grid">
						<?php foreach ( $types as $slug => $label ) : ?>
							<label class="dtb-type-card <?php echo 'single_post' === $slug ? 'dtb-type-card--selected' : ''; ?>">
								<input type="radio" name="template_type" value="<?php echo esc_attr( $slug ); ?>"
									<?php checked( $slug, 'single_post' ); ?>>
								<span class="dtb-type-card__icon"><?php echo esc_html( dtb_get_type_icon( $slug ) ); ?></span>
								<span class="dtb-type-card__label"><?php echo esc_html( $label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="dtb-form-group">
					<label for="template_title"><?php esc_html_e( 'Template Name', 'dynamic-theme-builder' ); ?></label>
					<input type="text" id="template_title" name="template_title" class="regular-text"
						placeholder="<?php esc_attr_e( 'e.g. Single Post Layout', 'dynamic-theme-builder' ); ?>" required>
				</div>

				<div class="dtb-modal__footer">
					<button type="button" class="dtb-btn dtb-btn--secondary dtb-modal__close"><?php esc_html_e( 'Cancel', 'dynamic-theme-builder' ); ?></button>
					<button type="submit" class="dtb-btn dtb-btn--primary">
						<?php esc_html_e( 'Create Template', 'dynamic-theme-builder' ); ?>
						<span class="dashicons dashicons-arrow-right-alt"></span>
					</button>
				</div>
			</form>
		</div>
	</div>

	<!-- Templates Table -->
	<?php if ( empty( $templates_data ) ) : ?>
		<div class="dtb-empty-state">
			<div class="dtb-empty-state__icon">🎨</div>
			<h2><?php esc_html_e( 'No Templates Yet', 'dynamic-theme-builder' ); ?></h2>
			<p><?php esc_html_e( 'Create your first template and design it with Elementor to dynamically apply it across your site.', 'dynamic-theme-builder' ); ?></p>
			<button class="dtb-btn dtb-btn--primary" id="dtb-open-new-template-empty">
				<?php esc_html_e( '+ Create Your First Template', 'dynamic-theme-builder' ); ?>
			</button>
		</div>
	<?php else : ?>
		<div class="dtb-table-wrap">
			<table class="dtb-table wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th class="dtb-col-title"><?php esc_html_e( 'Template Name', 'dynamic-theme-builder' ); ?></th>
						<th class="dtb-col-type"><?php esc_html_e( 'Type', 'dynamic-theme-builder' ); ?></th>
						<th class="dtb-col-conditions"><?php esc_html_e( 'Conditions', 'dynamic-theme-builder' ); ?></th>
						<th class="dtb-col-priority"><?php esc_html_e( 'Priority', 'dynamic-theme-builder' ); ?></th>
						<th class="dtb-col-date"><?php esc_html_e( 'Date', 'dynamic-theme-builder' ); ?></th>
						<th class="dtb-col-actions"><?php esc_html_e( 'Actions', 'dynamic-theme-builder' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $templates_data as $tpl ) : ?>
						<tr data-template-id="<?php echo esc_attr( $tpl['id'] ); ?>">
							<td class="dtb-col-title">
								<strong>
									<a href="<?php echo esc_url( $tpl['elementor_url'] ); ?>">
										<?php echo esc_html( $tpl['title'] ); ?>
									</a>
								</strong>
							</td>
							<td class="dtb-col-type">
								<span class="dtb-badge dtb-badge--type">
									<?php echo esc_html( $tpl['type_label'] ); ?>
								</span>
							</td>
							<td class="dtb-col-conditions">
								<?php if ( $tpl['conditions_count'] > 0 ) : ?>
									<a href="<?php echo esc_url( $tpl['conditions_url'] ); ?>" class="dtb-conditions-link">
										<?php
										printf(
											/* translators: %d: number of conditions */
											esc_html( _n( '%d Condition', '%d Conditions', $tpl['conditions_count'], 'dynamic-theme-builder' ) ),
											esc_html( $tpl['conditions_count'] )
										);
										?>
									</a>
								<?php else : ?>
									<a href="<?php echo esc_url( $tpl['conditions_url'] ); ?>" class="dtb-conditions-add">
										<span class="dashicons dashicons-plus-alt"></span>
										<?php esc_html_e( 'Add Condition', 'dynamic-theme-builder' ); ?>
									</a>
								<?php endif; ?>
							</td>
							<td class="dtb-col-priority"><?php echo esc_html( $tpl['priority'] ); ?></td>
							<td class="dtb-col-date"><?php echo esc_html( $tpl['date'] ); ?></td>
							<td class="dtb-col-actions">
								<div class="dtb-row-actions">
									<a href="<?php echo esc_url( $tpl['elementor_url'] ); ?>"
										class="dtb-action-btn dtb-action-btn--edit"
										title="<?php esc_attr_e( 'Edit with Elementor', 'dynamic-theme-builder' ); ?>">
										<span class="dashicons dashicons-edit"></span>
									</a>
									<a href="<?php echo esc_url( $tpl['conditions_url'] ); ?>"
										class="dtb-action-btn dtb-action-btn--conditions"
										title="<?php esc_attr_e( 'Display Conditions', 'dynamic-theme-builder' ); ?>">
										<span class="dashicons dashicons-filter"></span>
									</a>
									<button class="dtb-action-btn dtb-action-btn--duplicate"
										data-id="<?php echo esc_attr( $tpl['id'] ); ?>"
										title="<?php esc_attr_e( 'Duplicate', 'dynamic-theme-builder' ); ?>">
										<span class="dashicons dashicons-admin-page"></span>
									</button>
									<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=dtb_export_template&template_id=' . $tpl['id'] . '&nonce=' . wp_create_nonce( 'dtb_admin_nonce' ) ) ); ?>"
										class="dtb-action-btn dtb-action-btn--export"
										title="<?php esc_attr_e( 'Export JSON', 'dynamic-theme-builder' ); ?>">
										<span class="dashicons dashicons-download"></span>
									</a>
									<button class="dtb-action-btn dtb-action-btn--delete"
										data-id="<?php echo esc_attr( $tpl['id'] ); ?>"
										title="<?php esc_attr_e( 'Delete', 'dynamic-theme-builder' ); ?>">
										<span class="dashicons dashicons-trash"></span>
									</button>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>

<?php
/**
 * Helper: get icon emoji for template type.
 *
 * @param string $slug Template type slug.
 * @return string
 */
function dtb_get_type_icon( string $slug ): string {
	$icons = array(
		'single_post'  => '📝',
		'single_page'  => '📄',
		'archive'      => '📚',
		'category'     => '🗂️',
		'tag'          => '🏷️',
		'search'       => '🔍',
		'author'       => '👤',
		'error_404'    => '🚫',
	);
	return $icons[ $slug ] ?? '📋';
}
?>
