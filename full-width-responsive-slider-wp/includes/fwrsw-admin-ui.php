<?php
/**
 * Shared admin UI pieces: page header and PRO upgrade card.
 * Replaces the old Facebook widget, PayPal donate button and affiliate banners.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pro page URL tagged with where the click came from, so Site Kit / Analytics shows which spot converts.
 */
function fwrsw_pro_url( $medium = 'admin' ) {
	return add_query_arg(
		array(
			'utm_source'   => 'fws-free',
			'utm_medium'   => sanitize_key( $medium ),
			'utm_campaign' => 'upgrade',
		),
		FWRSW_PRO_URL
	);
}

function fwrsw_admin_header() {
	wp_enqueue_style( 'fwrsw-admin-ui' );

	$page  = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$links = array(
		'responsive_full_width_slider_wp'                  => __( 'Settings', 'full-width-responsive-slider-wp' ),
		'responsive_full_width_slider_wp_media_management' => __( 'Manage Images', 'full-width-responsive-slider-wp' ),
		'responsive_full_width_slider_wp_media_preview'    => __( 'Preview', 'full-width-responsive-slider-wp' ),
	);
	$engine = fwrsw_engine();
	?>
	<div class="fwrsw-head">
		<div class="fwrsw-head__brand">
			<span class="dashicons dashicons-slides" aria-hidden="true"></span>
			<strong><?php echo esc_html__( 'Full Width Slider', 'full-width-responsive-slider-wp' ); ?></strong>
			<span class="fwrsw-badge"><?php echo esc_html( 'v' . FWRSW_VERSION ); ?></span>
			<span class="fwrsw-badge fwrsw-badge--<?php echo esc_attr( $engine ); ?>">
				<?php echo 'modern' === $engine ? esc_html__( 'Modern engine', 'full-width-responsive-slider-wp' ) : esc_html__( 'Legacy engine', 'full-width-responsive-slider-wp' ); ?>
			</span>
		</div>
		<nav class="fwrsw-head__nav">
			<?php foreach ( $links as $slug => $label ) : ?>
				<a class="<?php echo $slug === $page ? 'is-current' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<a class="button button-primary fwrsw-head__pro" target="_blank" rel="noopener" href="<?php echo esc_url( fwrsw_pro_url( 'header' ) ); ?>"><?php echo esc_html__( 'Upgrade to Pro', 'full-width-responsive-slider-wp' ); ?></a>
		</nav>
	</div>
	<?php if ( 'legacy' === $engine && 'responsive_full_width_slider_wp' !== $page ) : ?>
		<div class="notice notice-info inline fwrsw-engine-tip"><p>
			<?php echo esc_html__( 'Your slider is using the Legacy engine. Switch to the Modern engine in Settings for faster loading, endless looping and better mobile swipe.', 'full-width-responsive-slider-wp' ); ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=responsive_full_width_slider_wp' ) ); ?>"><?php echo esc_html__( 'Open Settings', 'full-width-responsive-slider-wp' ); ?></a>
		</p></div>
	<?php endif; ?>
	<?php
}

/**
 * @param string $layout 'sidebar' (postbox in the right column) or 'inline' (full-width strip).
 */
function fwrsw_pro_card( $layout = 'sidebar' ) {
	wp_enqueue_style( 'fwrsw-admin-ui' );

	$features = array(
		__( 'Unlimited sliders, each with its own settings', 'full-width-responsive-slider-wp' ),
		__( 'Call-to-action button on every slide', 'full-width-responsive-slider-wp' ),
		__( 'Custom sort order or random order', 'full-width-responsive-slider-wp' ),
		__( 'Caption position, style and colours, plus a separate phone image', 'full-width-responsive-slider-wp' ),
		__( 'WordPress Multisite support', 'full-width-responsive-slider-wp' ),
	);
	?>
	<div class="fwrsw-pro fwrsw-pro--<?php echo esc_attr( $layout ); ?><?php echo 'sidebar' === $layout ? ' postbox' : ''; ?>">
		<div class="fwrsw-pro__inner">
			<h3 class="fwrsw-pro__title"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><?php echo esc_html__( 'Full Width Slider Pro', 'full-width-responsive-slider-wp' ); ?></h3>
			<p class="fwrsw-pro__tagline"><?php echo esc_html__( 'Build a different hero for every page', 'full-width-responsive-slider-wp' ); ?></p>
			<ul class="fwrsw-pro__list">
				<?php foreach ( $features as $f ) : ?>
					<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php echo esc_html( $f ); ?></li>
				<?php endforeach; ?>
			</ul>
			<a class="button button-primary button-hero fwrsw-pro__cta" target="_blank" rel="noopener" href="<?php echo esc_url( fwrsw_pro_url( 'pro-card-' . $layout ) ); ?>"><?php echo esc_html__( 'Get Pro – one-time payment', 'full-width-responsive-slider-wp' ); ?></a>
			<p class="fwrsw-pro__note"><?php echo esc_html__( 'Your slider, images and settings move to Pro automatically.', 'full-width-responsive-slider-wp' ); ?></p>
		</div>
	</div>
	<?php
}

/**
 * "Settings" and "Go Pro" links on the Plugins screen.
 */
function fwrsw_plugin_action_links( $links ) {
	$settings = '<a href="' . esc_url( admin_url( 'admin.php?page=responsive_full_width_slider_wp' ) ) . '">' . esc_html__( 'Settings', 'full-width-responsive-slider-wp' ) . '</a>';
	$pro      = '<a href="' . esc_url( fwrsw_pro_url( 'plugins-list' ) ) . '" target="_blank" rel="noopener" style="color:#1a7f37;font-weight:600">' . esc_html__( 'Go Pro', 'full-width-responsive-slider-wp' ) . '</a>';
	array_unshift( $links, $settings );
	$links[] = $pro;
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( FWRSW_FILE ), 'fwrsw_plugin_action_links' );

/**
 * Small "PRO" pill that links to the Pro page.
 */
function fwrsw_pro_badge( $medium ) {
	return '<a class="fwrsw-lock" href="' . esc_url( fwrsw_pro_url( $medium ) ) . '" target="_blank" rel="noopener"><span class="dashicons dashicons-lock" aria-hidden="true"></span>' . esc_html__( 'PRO', 'full-width-responsive-slider-wp' ) . '</a>';
}

/**
 * Add/Edit Image: per-slide link (free).
 */
function fwrsw_slide_link_fields( $link_url, $new_tab ) {
	?>
	<div class="stuffbox fwrsw-box" id="fwrsw_linkbox" style="width:100%">
		<h3><label for="fwrsw_link_url"><?php echo esc_html__( 'Slide Link', 'full-width-responsive-slider-wp' ); ?></label></h3>
		<div class="inside">
			<input type="url" id="fwrsw_link_url" name="fwrsw_link_url" class="regular-text" style="width:100%;max-width:520px" placeholder="https://" value="<?php echo esc_attr( $link_url ); ?>">
			<p class="description"><?php echo esc_html__( 'Optional. Visitors who click anywhere on this slide go to this address. Leave empty for no link.', 'full-width-responsive-slider-wp' ); ?></p>
			<label style="display:inline-block;margin-top:8px">
				<input type="checkbox" name="fwrsw_link_new_tab" value="1" <?php checked( intval( $new_tab ), 1 ); ?>>
				<?php echo esc_html__( 'Open in a new tab', 'full-width-responsive-slider-wp' ); ?>
			</label>
		</div>
	</div>
	<?php
}

/**
 * Add/Edit Image: the Pro call-to-action button, shown locked.
 */
function fwrsw_locked_cta_fields() {
	?>
	<div class="stuffbox fwrsw-box fwrsw-locked" style="width:100%">
		<h3><label><?php echo esc_html__( 'Call-to-Action Button', 'full-width-responsive-slider-wp' ); ?> <?php echo fwrsw_pro_badge( 'locked-cta-button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></label></h3>
		<div class="inside">
			<div class="fwrsw-locked__grid" aria-disabled="true">
				<label><?php echo esc_html__( 'Button text', 'full-width-responsive-slider-wp' ); ?>
					<input type="text" disabled placeholder="<?php echo esc_attr__( 'Shop the collection', 'full-width-responsive-slider-wp' ); ?>">
				</label>
				<label><?php echo esc_html__( 'Button link', 'full-width-responsive-slider-wp' ); ?>
					<input type="url" disabled placeholder="https://">
				</label>
			</div>
			<p class="description">
				<?php echo esc_html__( 'Add a clickable button on top of each slide, like "Shop now" or "Book a call".', 'full-width-responsive-slider-wp' ); ?>
				<a href="<?php echo esc_url( fwrsw_pro_url( 'locked-cta-button' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html__( 'Available in Pro →', 'full-width-responsive-slider-wp' ); ?></a>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Settings: Slide Order row, with the Pro orders shown locked.
 */
function fwrsw_locked_order_row() {
	?>
	<tr>
		<td class="label"><label for="fwrsw_slide_order"><?php echo esc_html__( 'Slide Order', 'full-width-responsive-slider-wp' ); ?></label></td>
		<td class="value">
			<select id="fwrsw_slide_order" class="select">
				<option selected="selected"><?php echo esc_html__( 'Newest first', 'full-width-responsive-slider-wp' ); ?></option>
				<option disabled><?php echo esc_html__( 'Custom drag-and-drop order (Pro)', 'full-width-responsive-slider-wp' ); ?></option>
				<option disabled><?php echo esc_html__( 'Random order on every visit (Pro)', 'full-width-responsive-slider-wp' ); ?></option>
			</select>
			<p class="description">
				<?php echo esc_html__( 'Slides show newest first.', 'full-width-responsive-slider-wp' ); ?>
				<a href="<?php echo esc_url( fwrsw_pro_url( 'locked-slide-order' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html__( 'Choose your own order or shuffle them with Pro →', 'full-width-responsive-slider-wp' ); ?></a>
			</p>
		</td>
	</tr>
	<?php
}

/**
 * Manage Images: "Add another slider" button, locked.
 */
function fwrsw_locked_new_slider_button() {
	?>
	<a class="button fwrsw-locked-btn" href="<?php echo esc_url( fwrsw_pro_url( 'locked-add-slider' ) ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr__( 'Create more sliders with Pro', 'full-width-responsive-slider-wp' ); ?>">
		<span class="dashicons dashicons-lock" aria-hidden="true"></span><?php echo esc_html__( 'Add Another Slider', 'full-width-responsive-slider-wp' ); ?> <span class="fwrsw-lock-tag"><?php echo esc_html__( 'PRO', 'full-width-responsive-slider-wp' ); ?></span>
	</a>
	<?php
}
