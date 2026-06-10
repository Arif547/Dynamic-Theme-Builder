<?php
/**
 * Conditions Admin View.
 *
 * Variables available:
 *  - $template      WP_Post   The template post.
 *  - $conditions    array     Saved conditions array.
 *  - $all           array     All registered condition definitions.
 *  - $types         array     Template type slug => label map.
 *
 * @package DynamicThemeBuilder
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $template instanceof \WP_Post ) {
	return;
}

$template_type  = get_post_meta( $template->ID, '_dtb_template_type', true );
$priority       = (int) get_post_meta( $template->ID, '_dtb_template_priority', true ) ?: 10;
$type_label     = $types[ $template_type ] ?? __( 'Unknown', 'dynamic-theme-builder' );
?>
<div class="wrap dtb-wrap">
	<div class="dtb-header">
		<div class="dtb-header__inner">
			<div class="dtb-header__title">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=dtb-theme-builder' ) ); ?>" class="dtb-back-link">
					<span class="dashicons dashicons-arrow-left-alt"></span>
				</a>
				<span class="dtb-logo">⚡</span>
				<h1>
					<?php
					printf(
						/* translators: %s: Template title */
						esc_html__( 'Display Conditions — %s', 'dynamic-theme-builder' ),
						esc_html( $template->post_title )
					);
					?>
				</h1>
				<span class="dtb-badge"><?php echo esc_html( $type_label ); ?></span>
			</div>
			<div class="dtb-header__actions">
				<a href="<?php echo esc_url( \DynamicThemeBuilder\Includes\Helpers::get_elementor_edit_url( $template->ID ) ); ?>"
					class="dtb-btn dtb-btn--secondary">
					<span class="dashicons dashicons-edit"></span>
					<?php esc_html_e( 'Edit Design', 'dynamic-theme-builder' ); ?>
				</a>
				<button class="dtb-btn dtb-btn--primary" id="dtb-save-conditions">
					<span class="dashicons dashicons-saved"></span>
					<?php esc_html_e( 'Save Conditions', 'dynamic-theme-builder' ); ?>
				</button>
			</div>
		</div>
	</div>

	<div class="dtb-conditions-layout">
		<!-- Priority -->
		<div class="dtb-card">
			<div class="dtb-card__header">
				<h3><?php esc_html_e( 'Priority', 'dynamic-theme-builder' ); ?></h3>
				<p class="dtb-card__desc"><?php esc_html_e( 'Higher numbers = higher priority (overrides lower priority templates).', 'dynamic-theme-builder' ); ?></p>
			</div>
			<div class="dtb-card__body">
				<input type="number" id="dtb-priority" value="<?php echo esc_attr( $priority ); ?>" min="1" max="100" class="small-text">
			</div>
		</div>

		<!-- Conditions Builder -->
		<div class="dtb-card dtb-card--conditions">
			<div class="dtb-card__header">
				<h3><?php esc_html_e( 'Display Conditions', 'dynamic-theme-builder' ); ?></h3>
				<p class="dtb-card__desc"><?php esc_html_e( 'Define where this template should appear on your site.', 'dynamic-theme-builder' ); ?></p>
			</div>
			<div class="dtb-card__body">
				<div id="dtb-conditions-list">
					<?php if ( empty( $conditions ) ) : ?>
						<div class="dtb-conditions-placeholder" id="dtb-conditions-placeholder">
							<p><?php esc_html_e( 'No conditions set. Click "Add Condition" to begin.', 'dynamic-theme-builder' ); ?></p>
						</div>
					<?php endif; ?>

					<?php foreach ( $conditions as $index => $condition ) : ?>
						<div class="dtb-condition-row" data-index="<?php echo absint( $index ); ?>">
							<select class="dtb-condition-operator" name="conditions[<?php echo absint( $index ); ?>][operator]">
								<option value="include" <?php selected( $condition['operator'] ?? 'include', 'include' ); ?>><?php esc_html_e( 'Include', 'dynamic-theme-builder' ); ?></option>
								<option value="exclude" <?php selected( $condition['operator'] ?? '', 'exclude' ); ?>><?php esc_html_e( 'Exclude', 'dynamic-theme-builder' ); ?></option>
							</select>
							<select class="dtb-condition-type" name="conditions[<?php echo absint( $index ); ?>][type]">
								<optgroup label="<?php esc_attr_e( 'General', 'dynamic-theme-builder' ); ?>">
									<option value="entire_site" <?php selected( $condition['type'] ?? '', 'entire_site' ); ?>><?php esc_html_e( 'Entire Site', 'dynamic-theme-builder' ); ?></option>
									<option value="all_posts" <?php selected( $condition['type'] ?? '', 'all_posts' ); ?>><?php esc_html_e( 'All Posts', 'dynamic-theme-builder' ); ?></option>
									<option value="all_pages" <?php selected( $condition['type'] ?? '', 'all_pages' ); ?>><?php esc_html_e( 'All Pages', 'dynamic-theme-builder' ); ?></option>
									<option value="search" <?php selected( $condition['type'] ?? '', 'search' ); ?>><?php esc_html_e( 'Search Results', 'dynamic-theme-builder' ); ?></option>
									<option value="not_found" <?php selected( $condition['type'] ?? '', 'not_found' ); ?>><?php esc_html_e( '404 Not Found', 'dynamic-theme-builder' ); ?></option>
								</optgroup>
								<optgroup label="<?php esc_attr_e( 'Specific Content', 'dynamic-theme-builder' ); ?>">
									<option value="single_post" <?php selected( $condition['type'] ?? '', 'single_post' ); ?>><?php esc_html_e( 'Specific Post', 'dynamic-theme-builder' ); ?></option>
									<option value="single_page" <?php selected( $condition['type'] ?? '', 'single_page' ); ?>><?php esc_html_e( 'Specific Page', 'dynamic-theme-builder' ); ?></option>
									<option value="category" <?php selected( $condition['type'] ?? '', 'category' ); ?>><?php esc_html_e( 'Category', 'dynamic-theme-builder' ); ?></option>
									<option value="tag" <?php selected( $condition['type'] ?? '', 'tag' ); ?>><?php esc_html_e( 'Tag', 'dynamic-theme-builder' ); ?></option>
									<option value="author" <?php selected( $condition['type'] ?? '', 'author' ); ?>><?php esc_html_e( 'Author', 'dynamic-theme-builder' ); ?></option>
								</optgroup>
							</select>
							<?php $val = $condition['value'] ?? ''; ?>
							<div class="dtb-condition-value-wrap" <?php echo empty( $val ) ? 'style="display:none;"' : ''; ?>>
								<select class="dtb-condition-value" name="conditions[<?php echo absint( $index ); ?>][value]">
									<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $val ); ?></option>
								</select>
							</div>
							<button type="button" class="dtb-condition-remove" title="<?php esc_attr_e( 'Remove', 'dynamic-theme-builder' ); ?>">
								<span class="dashicons dashicons-no-alt"></span>
							</button>
						</div>
					<?php endforeach; ?>
				</div>

				<button class="dtb-btn dtb-btn--outline" id="dtb-add-condition">
					<span class="dashicons dashicons-plus-alt"></span>
					<?php esc_html_e( 'Add Condition', 'dynamic-theme-builder' ); ?>
				</button>
			</div>
		</div>

		<!-- Preview Info -->
		<div class="dtb-card dtb-card--info">
			<div class="dtb-card__header">
				<h3><?php esc_html_e( '💡 How Conditions Work', 'dynamic-theme-builder' ); ?></h3>
			</div>
			<div class="dtb-card__body dtb-info-list">
				<p><?php esc_html_e( 'Include conditions determine where the template is shown.', 'dynamic-theme-builder' ); ?></p>
				<p><?php esc_html_e( 'Exclude conditions override include conditions for specific content.', 'dynamic-theme-builder' ); ?></p>
				<p><?php esc_html_e( 'When multiple templates match, the one with higher priority wins.', 'dynamic-theme-builder' ); ?></p>
			</div>
		</div>
	</div>
</div>

<!-- Condition Row Template (JavaScript template) -->
<script type="text/html" id="tmpl-dtb-condition-row">
<div class="dtb-condition-row" data-index="{{data.index}}">
	<select class="dtb-condition-operator" name="conditions[{{data.index}}][operator]">
		<option value="include"><?php esc_html_e( 'Include', 'dynamic-theme-builder' ); ?></option>
		<option value="exclude"><?php esc_html_e( 'Exclude', 'dynamic-theme-builder' ); ?></option>
	</select>

	<select class="dtb-condition-type" name="conditions[{{data.index}}][type]">
		<optgroup label="<?php esc_attr_e( 'General', 'dynamic-theme-builder' ); ?>">
			<option value="entire_site"><?php esc_html_e( 'Entire Site', 'dynamic-theme-builder' ); ?></option>
			<option value="all_posts"><?php esc_html_e( 'All Posts', 'dynamic-theme-builder' ); ?></option>
			<option value="all_pages"><?php esc_html_e( 'All Pages', 'dynamic-theme-builder' ); ?></option>
			<option value="search"><?php esc_html_e( 'Search Results', 'dynamic-theme-builder' ); ?></option>
			<option value="not_found"><?php esc_html_e( '404 Not Found', 'dynamic-theme-builder' ); ?></option>
		</optgroup>
		<optgroup label="<?php esc_attr_e( 'Specific Content', 'dynamic-theme-builder' ); ?>">
			<option value="single_post"><?php esc_html_e( 'Specific Post', 'dynamic-theme-builder' ); ?></option>
			<option value="single_page"><?php esc_html_e( 'Specific Page', 'dynamic-theme-builder' ); ?></option>
			<option value="category"><?php esc_html_e( 'Category', 'dynamic-theme-builder' ); ?></option>
			<option value="tag"><?php esc_html_e( 'Tag', 'dynamic-theme-builder' ); ?></option>
			<option value="author"><?php esc_html_e( 'Author', 'dynamic-theme-builder' ); ?></option>
		</optgroup>
	</select>

	<div class="dtb-condition-value-wrap" style="display:none;">
		<select class="dtb-condition-value" name="conditions[{{data.index}}][value]">
			<option value="0"><?php esc_html_e( '— Select —', 'dynamic-theme-builder' ); ?></option>
		</select>
	</div>

	<button type="button" class="dtb-condition-remove" title="<?php esc_attr_e( 'Remove', 'dynamic-theme-builder' ); ?>">
		<span class="dashicons dashicons-no-alt"></span>
	</button>
</div>
</script>

<script>
var dtbTemplateId = <?php echo absint( $template->ID ); ?>;
var dtbSavedConditions = <?php echo wp_json_encode( $conditions ); ?>;
</script>
