<?php
/**
 * Modern engine: settings helpers, upgrade routine, asset registration and front-end render.
 *
 * The legacy jQuery/Hammer engine in the main plugin file is left untouched.
 * Existing installs stay on Legacy until the site owner switches; new installs start on Modern.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset version = plugin version + file modification time, so a new build is never served from a stale cache.
 */
function fwrsw_asset_ver( $rel ) {
	$file = FWRSW_DIR . ltrim( $rel, '/' );
	return FWRSW_VERSION . ( file_exists( $file ) ? '.' . filemtime( $file ) : '' );
}

/**
 * Defaults used to fill missing keys. slider_engine defaults to "legacy" on purpose:
 * a site that upgraded but has not yet run the upgrade routine must keep its old look.
 * New installs get "modern" written explicitly by the activation hook.
 */
function fwrsw_default_settings() {
	return array(
		'slider_Speed'        => 1000,
		'ease'                => 'ease-out',
		'height'              => 500,
		'height_tablets'      => 400,
		'height_sphone'       => 300,
		'slider_Drag'         => 1,
		'slider_Dots'         => 1,
		'slider_Dots_prev'    => 1,
		'slider_Arrows'       => 1,
		'auto_slide'          => 0,
		'auto_slide_interval' => 5000,
		'allow_btrans'        => 1,
		'slider_engine'       => 'legacy',
		'pause_on_hover'      => 1,
	);
}

function fwrsw_get_settings() {
	$saved = get_option( 'fwrsw_full_width_settings' );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( fwrsw_default_settings(), $saved );
}

function fwrsw_engine() {
	$settings = fwrsw_get_settings();
	return ( 'modern' === $settings['slider_engine'] ) ? 'modern' : 'legacy';
}

/**
 * One-time upgrade for sites updating from 1.1.x: pin them to Legacy so nothing changes visually.
 */
function fwrsw_maybe_upgrade() {
	fwrsw_maybe_upgrade_schema();

	$db_version = get_option( 'fwrsw_db_version' );
	if ( $db_version && version_compare( $db_version, FWRSW_VERSION, '>=' ) ) {
		return;
	}

	$saved = get_option( 'fwrsw_full_width_settings' );
	if ( is_array( $saved ) ) {
		if ( ! isset( $saved['slider_engine'] ) ) {
			$saved['slider_engine'] = 'legacy';
		}
		if ( ! isset( $saved['pause_on_hover'] ) ) {
			$saved['pause_on_hover'] = 1;
		}
		update_option( 'fwrsw_full_width_settings', $saved );
	}

	update_option( 'fwrsw_db_version', FWRSW_VERSION );
}
add_action( 'plugins_loaded', 'fwrsw_maybe_upgrade', 5 );

/**
 * Schema v2: per-slide link columns. Uses explicit ALTERs (safer than dbDelta on the old table definition).
 */
function fwrsw_maybe_upgrade_schema() {
	if ( intval( get_option( 'fwrsw_schema', 1 ) ) >= 2 ) {
		return;
	}
	global $wpdb;
	$table = $wpdb->prefix . 'e_fw_slider';

	// One-time schema upgrade of the plugin's own table (runs once, guarded by the fwrsw_schema option).
	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) {
		$cols = $wpdb->get_col( "SHOW COLUMNS FROM `{$wpdb->prefix}e_fw_slider`", 0 );
		if ( ! in_array( 'link_url', $cols, true ) ) {
			$wpdb->query( "ALTER TABLE `{$wpdb->prefix}e_fw_slider` ADD COLUMN `link_url` varchar(500) NOT NULL DEFAULT ''" );
		}
		if ( ! in_array( 'link_new_tab', $cols, true ) ) {
			$wpdb->query( "ALTER TABLE `{$wpdb->prefix}e_fw_slider` ADD COLUMN `link_new_tab` tinyint(1) NOT NULL DEFAULT 0" );
		}
		// Mass Add used to omit this column; give it a default so inserts never fail on strict MySQL.
		$wpdb->query( "ALTER TABLE `{$wpdb->prefix}e_fw_slider` MODIFY `HdnMediaSelection` varchar(300) NOT NULL DEFAULT ''" );
	}
	// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange

	update_option( 'fwrsw_schema', 2 );
}

/**
 * Save the link fields posted from the Add/Edit Image form.
 */
function fwrsw_save_slide_link( $id ) {
	$id = intval( $id );
	if ( $id <= 0 ) {
		return;
	}
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce checked by the caller (check_admin_referer).
	$url     = isset( $_POST['fwrsw_link_url'] ) ? esc_url_raw( trim( sanitize_text_field( wp_unslash( $_POST['fwrsw_link_url'] ) ) ) ) : '';
	$new_tab = ! empty( $_POST['fwrsw_link_new_tab'] ) ? 1 : 0;
	// phpcs:enable
	$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
		$wpdb->prefix . 'e_fw_slider',
		array(
			'link_url'     => $url,
			'link_new_tab' => $new_tab,
		),
		array( 'id' => $id ),
		array( '%s', '%d' ),
		array( '%d' )
	);
}

/**
 * Registered on init so the same handles work on the front end, the admin Preview page and the block editor.
 */
function fwrsw_register_modern_assets() {
	if ( wp_style_is( 'fwrsw-modern', 'registered' ) ) {
		return;
	}
	wp_register_style( 'fwrsw-modern', FWRSW_URL . 'modern/fwrsw-modern.css', array(), fwrsw_asset_ver( 'modern/fwrsw-modern.css' ) );
	wp_register_script( 'fwrsw-modern', FWRSW_URL . 'modern/fwrsw-modern.js', array(), fwrsw_asset_ver( 'modern/fwrsw-modern.js' ), true );
	wp_register_style( 'fwrsw-admin-ui', FWRSW_URL . 'css/fwrsw-admin-ui.css', array(), fwrsw_asset_ver( 'css/fwrsw-admin-ui.css' ) );
}
add_action( 'init', 'fwrsw_register_modern_assets', 5 );

/**
 * Slides in the same order the legacy engine uses (newest first).
 */
function fwrsw_get_slides() {
	static $rows = null;
	if ( null !== $rows ) {
		return $rows;
	}
	global $wpdb;
	$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}e_fw_slider ORDER BY createdon DESC", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table; cached per request in a static.
	if ( ! is_array( $rows ) ) {
		$rows = array();
	}
	return $rows;
}

/**
 * Find the Media Library attachment a slide was copied from, so we can serve srcset.
 * Lookups are cached in one autoload-off option to avoid a query per slide per page view.
 */
function fwrsw_source_attachment_id( $source_url ) {
	$source_url = trim( (string) $source_url );
	if ( '' === $source_url ) {
		return 0;
	}

	$map = get_option( 'fwrsw_attachment_map' );
	if ( ! is_array( $map ) ) {
		$map = array();
	}
	$key = md5( $source_url );

	if ( isset( $map[ $key ] ) ) {
		return (int) $map[ $key ];
	}

	$id          = (int) attachment_url_to_postid( $source_url );
	$map[ $key ] = $id;
	update_option( 'fwrsw_attachment_map', $map, false );

	return $id;
}

function fwrsw_allowed_ease( $ease ) {
	$allowed = array( 'ease', 'linear', 'ease-in', 'ease-out', 'ease-in-out', 'cubic-bezier(.16,.92,0,.8)' );
	return in_array( $ease, $allowed, true ) ? $ease : 'ease-out';
}

/**
 * Render the Modern slider.
 *
 * Shortcode attributes:
 *  - lazy_first="1"  lazy-load the first slide too (use when the slider sits below the fold).
 *  - class="..."     extra CSS class on the wrapper.
 */
function fwrsw_render_modern( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'lazy_first' => 0,
			'class'      => '',
		),
		$atts,
		'fwrsw_print_responsive_full_width_slider_wp'
	);

	$rows = fwrsw_get_slides();
	if ( empty( $rows ) ) {
		return '';
	}

	fwrsw_register_modern_assets();
	wp_enqueue_style( 'fwrsw-modern' );
	wp_enqueue_script( 'fwrsw-modern' );

	$s       = fwrsw_get_settings();
	$uploads = wp_upload_dir();
	$baseurl = trailingslashit( $uploads['baseurl'] ) . 'full-width-responsive-slider-wp/';
	$count   = count( $rows );
	$uid     = 'fwrsw-' . wp_unique_id();

	$h  = max( 100, intval( $s['height'] ) );
	$ht = max( 100, intval( $s['height_tablets'] ) );
	$hm = max( 100, intval( $s['height_sphone'] ) );

	$effect = ( 'fade' === $s['ease'] ) ? 'fade' : 'slide';
	$ease   = fwrsw_allowed_ease( $s['ease'] );
	$speed  = max( 0, min( 10000, intval( $s['slider_Speed'] ) ) );

	$autoplay = ( 1 === intval( $s['auto_slide'] ) && $count > 1 ) ? 1 : 0;
	$interval = max( 1000, intval( $s['auto_slide_interval'] ) );
	$stripes  = intval( $s['allow_btrans'] ) ? 1 : 0;
	$preview  = intval( $s['slider_Dots_prev'] ) ? 1 : 0;

	$style = sprintf(
		'--fwrsw-h:%dpx;--fwrsw-h-t:%dpx;--fwrsw-h-m:%dpx;--fwrsw-speed:%dms;--fwrsw-ease:%s;--fwrsw-interval:%dms;',
		$h,
		$ht,
		$hm,
		$speed,
		$ease,
		$interval
	);

	$classes = array( 'fwrsw-m', 'fwrsw-m--' . $effect );
	if ( $stripes ) {
		$classes[] = 'fwrsw-m--stripes';
	}
	if ( $autoplay ) {
		$classes[] = 'fwrsw-m--autoplay';
	}
	if ( '' !== trim( $atts['class'] ) ) {
		foreach ( preg_split( '/\s+/', trim( $atts['class'] ) ) as $c ) {
			$classes[] = sanitize_html_class( $c );
		}
	}

	$out  = '<div id="' . esc_attr( $uid ) . '" class="' . esc_attr( implode( ' ', $classes ) ) . '" style="' . esc_attr( $style ) . '"';
	$out .= ' role="region" aria-roledescription="carousel" aria-label="' . esc_attr__( 'Image slider', 'full-width-responsive-slider-wp' ) . '"';
	$out .= ' data-effect="' . esc_attr( $effect ) . '"';
	$out .= ' data-speed="' . esc_attr( $speed ) . '"';
	$out .= ' data-autoplay="' . esc_attr( $autoplay ) . '"';
	$out .= ' data-interval="' . esc_attr( $interval ) . '"';
	$out .= ' data-stripes="' . esc_attr( $stripes ) . '"';
	$out .= ' data-drag="' . esc_attr( intval( $s['slider_Drag'] ) ? 1 : 0 ) . '"';
	$out .= ' data-pause-hover="' . esc_attr( intval( $s['pause_on_hover'] ) ? 1 : 0 ) . '"';
	$out .= ' tabindex="0">';

	$thumbs = array();

	$out .= '<div class="fwrsw-m__viewport" aria-live="' . ( $autoplay ? 'off' : 'polite' ) . '">';

	foreach ( array_values( $rows ) as $i => $row ) {
		$src   = $baseurl . $row['image_name'];
		$title = trim( (string) $row['title'] );
		$desc  = trim( (string) $row['image_description'] );

		$is_first = ( 0 === $i );
		$eager    = $is_first && ! intval( $atts['lazy_first'] );

		/*
		 * Only the first slide gets a real src. The rest use data-src and are swapped in by the script
		 * after the page has loaded (and just before they are shown), so they never compete with the hero image.
		 */
		$src_key    = $is_first ? 'src' : 'data-src';
		$srcset_key = $is_first ? 'srcset' : 'data-srcset';

		$img_attrs = array(
			'class'    => 'fwrsw-m__img',
			$src_key   => esc_url( $src ),
			'alt'      => esc_attr( wp_strip_all_tags( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) ) ),
			'decoding' => 'async',
			'loading'  => $eager ? 'eager' : 'lazy',
			'sizes'    => '100vw',
		);
		if ( $eager ) {
			$img_attrs['fetchpriority'] = 'high';
		}

		$att_id = fwrsw_source_attachment_id( isset( $row['HdnMediaSelection'] ) ? $row['HdnMediaSelection'] : '' );

		// Small image for the hover preview on the pager; falls back to the slide image itself.
		$thumb = $att_id ? wp_get_attachment_image_url( $att_id, 'medium' ) : '';
		$thumbs[ $i ] = $thumb ? $thumb : $src;

		if ( $att_id ) {
			$srcset = wp_get_attachment_image_srcset( $att_id, 'full' );
			if ( $srcset ) {
				$img_attrs[ $srcset_key ] = esc_attr( $srcset );
			}
		}

		$img = '<img';
		foreach ( $img_attrs as $k => $v ) {
			$img .= ' ' . $k . '="' . $v . '"';
		}
		$img .= '>';

		$out .= '<div class="fwrsw-m__slide' . ( $is_first ? ' is-active' : '' ) . '" role="group" aria-roledescription="slide"';
		/* translators: 1: slide number, 2: total slides */
		$out .= ' aria-label="' . esc_attr( sprintf( __( '%1$d of %2$d', 'full-width-responsive-slider-wp' ), $i + 1, $count ) ) . '"';
		$out .= $is_first ? '' : ' aria-hidden="true"';
		$out .= '>' . $img;

		$link = isset( $row['link_url'] ) ? trim( (string) $row['link_url'] ) : '';
		if ( '' !== $link ) {
			$label = '' !== $title ? wp_strip_all_tags( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) ) : __( 'Open slide link', 'full-width-responsive-slider-wp' );
			$out  .= '<a class="fwrsw-m__link" href="' . esc_url( $link ) . '" draggable="false" aria-label="' . esc_attr( $label ) . '"';
			$out  .= ! empty( $row['link_new_tab'] ) ? ' target="_blank" rel="noopener"' : '';
			$out  .= $is_first ? '' : ' tabindex="-1"';
			$out  .= '></a>';
		}

		if ( '' !== $title || '' !== $desc ) {
			$out .= '<div class="fwrsw-m__caption">';
			if ( '' !== $title ) {
				$out .= '<div class="fwrsw-m__title">' . esc_html( $title ) . '</div>';
			}
			if ( '' !== $desc ) {
				$out .= '<div class="fwrsw-m__desc">' . esc_html( $desc ) . '</div>';
			}
			$out .= '</div>';
		}
		$out .= '</div>';
	}

	$out .= '</div>';

	if ( $stripes && $count > 1 ) {
		$out .= '<div class="fwrsw-m__stripes" aria-hidden="true">' . str_repeat( '<i></i>', 10 ) . '</div>';
	}

	if ( $count > 1 && intval( $s['slider_Arrows'] ) ) {
		$out .= '<button type="button" class="fwrsw-m__arrow fwrsw-m__arrow--prev" aria-label="' . esc_attr__( 'Previous slide', 'full-width-responsive-slider-wp' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15.5 4.5 8 12l7.5 7.5"/></svg></button>';
		$out .= '<button type="button" class="fwrsw-m__arrow fwrsw-m__arrow--next" aria-label="' . esc_attr__( 'Next slide', 'full-width-responsive-slider-wp' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8.5 4.5 16 12l-7.5 7.5"/></svg></button>';
	}

	if ( $count > 1 && intval( $s['slider_Dots'] ) ) {
		$out .= '<div class="fwrsw-m__dots' . ( $preview ? ' has-preview' : '' ) . '">';
		for ( $i = 0; $i < $count; $i++ ) {
			/* translators: %d: slide number */
			$out .= '<button type="button" class="fwrsw-m__dot" data-index="' . $i . '" aria-label="' . esc_attr( sprintf( __( 'Go to slide %d', 'full-width-responsive-slider-wp' ), $i + 1 ) ) . '"' . ( 0 === $i ? ' aria-current="true"' : '' ) . '>';
			if ( $preview ) {
				// Thumbnail is only fetched when the visitor first hovers/focuses the pager.
				$out .= '<span class="fwrsw-m__thumb" data-bg="' . esc_url( $thumbs[ $i ] ) . '" aria-hidden="true"></span>';
			}
			$out .= '<span class="fwrsw-m__bar" aria-hidden="true"></span></button>';
		}
		$out .= '</div>';
	}

	$out .= '</div>';

	return $out;
}

/**
 * Admin "Preview Slider" page when the Modern engine is active.
 */
function fwrsw_modern_preview_page() {
	$shortcode = '[fwrsw_print_responsive_full_width_slider_wp]';
	$html      = fwrsw_render_modern();
	?>
	<div class="wrap fwrsw-wrap">
		<?php fwrsw_admin_header(); ?>
		<h2><?php echo esc_html__( 'Slider Preview', 'full-width-responsive-slider-wp' ); ?></h2>

		<?php if ( '' === $html ) : ?>
			<div class="notice notice-info inline"><p>
				<?php echo esc_html__( 'No images yet.', 'full-width-responsive-slider-wp' ); ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=responsive_full_width_slider_wp_media_management' ) ); ?>"><?php echo esc_html__( 'Add images', 'full-width-responsive-slider-wp' ); ?></a>
			</p></div>
		<?php else : ?>
			<div class="fwrsw-preview-stage"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in fwrsw_render_modern(). ?></div>
		<?php endif; ?>

		<div class="fwrsw-usage">
			<div class="fwrsw-usage__item">
				<h3><?php echo esc_html__( 'Block editor', 'full-width-responsive-slider-wp' ); ?></h3>
				<p><?php echo esc_html__( 'Add the "Full Width Slider" block. Set alignment to Full width for an edge-to-edge hero.', 'full-width-responsive-slider-wp' ); ?></p>
			</div>
			<div class="fwrsw-usage__item">
				<h3><?php echo esc_html__( 'Shortcode', 'full-width-responsive-slider-wp' ); ?></h3>
				<input type="text" readonly value="<?php echo esc_attr( $shortcode ); ?>" onclick="this.select()">
			</div>
			<div class="fwrsw-usage__item">
				<h3><?php echo esc_html__( 'Theme template (PHP)', 'full-width-responsive-slider-wp' ); ?></h3>
				<input type="text" readonly value="<?php echo esc_attr( "<?php echo do_shortcode( '" . $shortcode . "' ); ?>" ); ?>" onclick="this.select()">
			</div>
		</div>

		<?php fwrsw_pro_card( 'inline' ); ?>
	</div>
	<?php
}
