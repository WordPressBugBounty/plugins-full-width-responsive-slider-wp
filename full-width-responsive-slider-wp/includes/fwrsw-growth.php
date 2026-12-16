<?php
/**
 * First-run help and review request.
 *
 * - "Add sample slides": one click fills an empty slider with bundled demo images.
 * - Welcome notice: shown after activation on the Dashboard / Plugins screens until slides exist or it is dismissed.
 * - Review request: only on this plugin's screens, only after the slider has been live for 7 days,
 *   snoozes for 30 days on "Maybe later", and never returns after "I already did" or a click on the review link.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FWRSW_REVIEW_URL', 'https://wordpress.org/support/plugin/full-width-responsive-slider-wp/reviews/#new-post' );

function fwrsw_slide_count() {
	global $wpdb;
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}e_fw_slider" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
}

function fwrsw_is_plugin_screen() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return 0 === strpos( $page, 'responsive_full_width_slider_wp' );
}

/* ------------------------------------------------------------------ */
/* Sample slides                                                       */
/* ------------------------------------------------------------------ */

function fwrsw_sample_slides_button( $size = 'hero' ) {
	if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_add_image' ) ) {
		return;
	}
	// A link, not a form: the empty state sits inside the bulk-actions form, and forms cannot be nested.
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=fwrsw_add_samples' ), 'fwrsw_add_samples' );
	?>
	<a class="button button-primary<?php echo 'hero' === $size ? ' button-hero' : ''; ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html__( 'Add 3 sample slides', 'full-width-responsive-slider-wp' ); ?></a>
	<?php
}

/**
 * Empty state for the Manage Images table.
 */
function fwrsw_empty_state() {
	?>
	<div class="fwrsw-empty">
		<span class="dashicons dashicons-format-gallery" aria-hidden="true"></span>
		<h3><?php echo esc_html__( 'Your slider has no images yet', 'full-width-responsive-slider-wp' ); ?></h3>
		<p><?php echo esc_html__( 'Start with sample slides to see how it looks on your site, then swap in your own images any time.', 'full-width-responsive-slider-wp' ); ?></p>
		<div class="fwrsw-empty__actions">
			<?php fwrsw_sample_slides_button(); ?>
			<a class="button button-hero" href="<?php echo esc_url( admin_url( 'admin.php?page=responsive_full_width_slider_wp_media_management&action=addedit' ) ); ?>"><?php echo esc_html__( 'Add my own image', 'full-width-responsive-slider-wp' ); ?></a>
		</div>
	</div>
	<?php
}

function fwrsw_handle_add_samples() {
	if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_add_image' ) ) {
		wp_die( esc_html__( 'Access Denied', 'full-width-responsive-slider-wp' ) );
	}
	check_admin_referer( 'fwrsw_add_samples' );

	global $wpdb;
	$uploads = wp_upload_dir();
	$dir     = trailingslashit( str_replace( '\\', '/', $uploads['basedir'] ) ) . 'full-width-responsive-slider-wp';
	wp_mkdir_p( $dir );

	$samples = array(
		1 => array(
			__( 'Welcome to your new hero slider', 'full-width-responsive-slider-wp' ),
			__( 'This is a sample slide. Edit it to change the title and text, or delete it when you add your own images.', 'full-width-responsive-slider-wp' ),
		),
		2 => array(
			__( 'Swipe it, click it, or let it play', 'full-width-responsive-slider-wp' ),
			__( 'Turn on Auto Slide in Settings and the pager shows a countdown to the next slide.', 'full-width-responsive-slider-wp' ),
		),
		3 => array(
			__( 'Make every slide clickable', 'full-width-responsive-slider-wp' ),
			__( 'Give any slide a link so visitors go straight to a page, product or offer.', 'full-width-responsive-slider-wp' ),
		),
	);

	$added = 0;
	$base  = current_time( 'timestamp' );
	foreach ( $samples as $n => $text ) {
		$src  = FWRSW_DIR . 'images/sample/fwrsw-sample-' . $n . '.jpg';
		$name = 'sample-' . $n . '-' . uniqid() . '.jpg';
		if ( ! file_exists( $src ) || ! @copy( $src, $dir . '/' . $name ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			continue;
		}
		$ok = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- plugin's own table.
			$wpdb->prefix . 'e_fw_slider',
			array(
				'title'             => $text[0],
				'image_name'        => $name,
				'image_description' => $text[1],
				'HdnMediaSelection' => '',
				// Newest first is the display order, so slide 1 gets the latest time.
				'createdon'         => gmdate( 'Y-m-d H:i:s', $base - $n ),
			),
			array( '%s', '%s', '%s', '%s', '%s' )
		);
		if ( $ok ) {
			$added++;
		}
	}

	update_option(
		'fwrsw_full_width_slider_msg',
		$added
			? array(
				'type'    => 'succ',
				/* translators: %d: number of slides */
				'message' => sprintf( __( '%d sample slides added. Open Preview to see them, or add the Full Width Slider block to a page.', 'full-width-responsive-slider-wp' ), $added ),
			)
			: array(
				'type'    => 'err',
				'message' => __( 'Could not copy the sample images. Please check that the uploads folder is writable.', 'full-width-responsive-slider-wp' ),
			)
	);

	wp_safe_redirect( admin_url( 'admin.php?page=responsive_full_width_slider_wp_media_management' ) );
	exit;
}
add_action( 'admin_post_fwrsw_add_samples', 'fwrsw_handle_add_samples' );

/* ------------------------------------------------------------------ */
/* Notice dismissals                                                   */
/* ------------------------------------------------------------------ */

function fwrsw_notice_url( $what ) {
	return wp_nonce_url( add_query_arg( 'fwrsw_notice', $what ), 'fwrsw_notice_' . $what );
}

function fwrsw_handle_notice_actions() {
	if ( empty( $_GET['fwrsw_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$what = sanitize_key( $_GET['fwrsw_notice'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! in_array( $what, array( 'welcome', 'review_later', 'review_done' ), true ) ) {
		return;
	}
	check_admin_referer( 'fwrsw_notice_' . $what );
	if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'fwrsw_responsive_full_width_slider_settings' ) ) {
		return;
	}

	if ( 'welcome' === $what ) {
		update_option( 'fwrsw_welcome', 'dismissed' );
	} elseif ( 'review_later' === $what ) {
		update_option( 'fwrsw_review', array( 'status' => 'snoozed', 'until' => time() + 30 * DAY_IN_SECONDS ) );
	} else {
		update_option( 'fwrsw_review', array( 'status' => 'done' ) );
	}

	if ( wp_doing_ajax() || ! empty( $_GET['fwrsw_ajax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_die( '', '', array( 'response' => 204 ) );
	}
	wp_safe_redirect( remove_query_arg( array( 'fwrsw_notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'fwrsw_handle_notice_actions' );

/* ------------------------------------------------------------------ */
/* Welcome notice                                                      */
/* ------------------------------------------------------------------ */

function fwrsw_flag_welcome() {
	if ( ! get_option( 'fwrsw_welcome' ) ) {
		add_option( 'fwrsw_welcome', 'pending' );
	}
}

function fwrsw_welcome_notice() {
	if ( 'pending' !== get_option( 'fwrsw_welcome' ) || ! current_user_can( 'fwrsw_responsive_full_width_slider_add_image' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) ) {
		return;
	}
	if ( fwrsw_slide_count() > 0 ) {
		update_option( 'fwrsw_welcome', 'done' );
		return;
	}
	wp_enqueue_style( 'fwrsw-admin-ui' );
	?>
	<div class="notice notice-success fwrsw-notice">
		<span class="dashicons dashicons-slides fwrsw-notice__icon" aria-hidden="true"></span>
		<div class="fwrsw-notice__body">
			<p><strong><?php echo esc_html__( 'Full Width Slider is ready.', 'full-width-responsive-slider-wp' ); ?></strong>
			<?php echo esc_html__( 'Add your images, or start with 3 sample slides to see it on your site in under a minute.', 'full-width-responsive-slider-wp' ); ?></p>
			<p class="fwrsw-notice__actions">
				<?php fwrsw_sample_slides_button( 'normal' ); ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=responsive_full_width_slider_wp_media_management&action=addedit' ) ); ?>"><?php echo esc_html__( 'Add my own image', 'full-width-responsive-slider-wp' ); ?></a>
				<a class="fwrsw-notice__dismiss" href="<?php echo esc_url( fwrsw_notice_url( 'welcome' ) ); ?>"><?php echo esc_html__( 'Dismiss', 'full-width-responsive-slider-wp' ); ?></a>
			</p>
		</div>
	</div>
	<?php
}
add_action( 'admin_notices', 'fwrsw_welcome_notice' );

/* ------------------------------------------------------------------ */
/* Review request                                                      */
/* ------------------------------------------------------------------ */

/**
 * Remember the first time the slider is shown to a visitor; the review clock starts here.
 */
function fwrsw_mark_first_use() {
	if ( is_admin() || get_option( 'fwrsw_first_use' ) ) {
		return;
	}
	add_option( 'fwrsw_first_use', time() );
}

function fwrsw_review_notice() {
	if ( ! fwrsw_is_plugin_screen() || ! current_user_can( 'fwrsw_responsive_full_width_slider_settings' ) ) {
		return;
	}
	$first = intval( get_option( 'fwrsw_first_use' ) );
	if ( ! $first || ( time() - $first ) < 7 * DAY_IN_SECONDS ) {
		return;
	}
	$state = get_option( 'fwrsw_review' );
	if ( is_array( $state ) ) {
		if ( isset( $state['status'] ) && 'done' === $state['status'] ) {
			return;
		}
		if ( isset( $state['until'] ) && time() < intval( $state['until'] ) ) {
			return;
		}
	}
	wp_enqueue_style( 'fwrsw-admin-ui' );
	$done = add_query_arg( 'fwrsw_ajax', 1, fwrsw_notice_url( 'review_done' ) );
	?>
	<div class="notice notice-info fwrsw-notice" id="fwrsw-review-notice">
		<span class="dashicons dashicons-star-filled fwrsw-notice__icon is-star" aria-hidden="true"></span>
		<div class="fwrsw-notice__body">
			<p><strong><?php echo esc_html__( 'Enjoying Full Width Slider?', 'full-width-responsive-slider-wp' ); ?></strong>
			<?php echo esc_html__( 'Your slider has been live for a week. A quick review on WordPress.org helps other site owners find it and keeps the free version improving. It takes about a minute.', 'full-width-responsive-slider-wp' ); ?></p>
			<p class="fwrsw-notice__actions">
				<a class="button button-primary" id="fwrsw-review-go" target="_blank" rel="noopener" href="<?php echo esc_url( FWRSW_REVIEW_URL ); ?>" data-done="<?php echo esc_url( $done ); ?>"><?php echo esc_html__( 'Leave a review', 'full-width-responsive-slider-wp' ); ?></a>
				<a class="button" href="<?php echo esc_url( fwrsw_notice_url( 'review_later' ) ); ?>"><?php echo esc_html__( 'Maybe later', 'full-width-responsive-slider-wp' ); ?></a>
				<a class="fwrsw-notice__dismiss" href="<?php echo esc_url( fwrsw_notice_url( 'review_done' ) ); ?>"><?php echo esc_html__( 'I already did', 'full-width-responsive-slider-wp' ); ?></a>
			</p>
		</div>
	</div>
	<script>
	( function () {
		var go = document.getElementById( 'fwrsw-review-go' );
		if ( ! go ) { return; }
		go.addEventListener( 'click', function () {
			try { fetch( go.getAttribute( 'data-done' ), { credentials: 'same-origin' } ); } catch ( e ) {}
			var n = document.getElementById( 'fwrsw-review-notice' );
			if ( n ) { n.style.display = 'none'; }
		} );
	} )();
	</script>
	<?php
}
add_action( 'admin_notices', 'fwrsw_review_notice' );
