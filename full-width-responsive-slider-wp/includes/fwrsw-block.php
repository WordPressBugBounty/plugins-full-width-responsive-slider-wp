<?php
/**
 * Gutenberg block: "Full Width Slider".
 *
 * Dynamic block that reuses the shortcode renderer. The editor shows a static summary card
 * (no live preview), with data preloaded inline so nothing is fetched when the block is opened.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fwrsw_register_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	wp_register_script(
		'fwrsw-block',
		FWRSW_URL . 'blocks/fwrsw-block.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		fwrsw_asset_ver( 'blocks/fwrsw-block.js' ),
		true
	);
	wp_register_style( 'fwrsw-block-editor', FWRSW_URL . 'blocks/fwrsw-block-editor.css', array(), fwrsw_asset_ver( 'blocks/fwrsw-block-editor.css' ) );

	if ( function_exists( 'wp_set_script_translations' ) ) {
		wp_set_script_translations( 'fwrsw-block', 'full-width-responsive-slider-wp', FWRSW_DIR . 'languages' );
	}

	register_block_type(
		'fwrsw/full-width-slider',
		array(
			'api_version'     => 3,
			'editor_script'   => 'fwrsw-block',
			'editor_style'    => 'fwrsw-block-editor',
			'render_callback' => 'fwrsw_render_block',
			'attributes'      => array(
				'align'     => array(
					'type'    => 'string',
					'default' => 'full',
				),
				'lazyFirst' => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'supports'        => array(
				'align' => array( 'wide', 'full' ),
				'html'  => false,
			),
		)
	);
}
add_action( 'init', 'fwrsw_register_block' );

function fwrsw_render_block( $attributes ) {
	$atts = array();
	if ( ! empty( $attributes['lazyFirst'] ) ) {
		$atts['lazy_first'] = 1;
	}

	$html = fwrsw_print_responsive_full_width_slider_wp_func( $atts );
	if ( '' === trim( (string) $html ) ) {
		return '';
	}

	$wrapper = function_exists( 'get_block_wrapper_attributes' )
		? get_block_wrapper_attributes( array( 'class' => 'fwrsw-block' ) )
		: 'class="wp-block-fwrsw-full-width-slider fwrsw-block' . ( ! empty( $attributes['align'] ) ? ' align' . esc_attr( $attributes['align'] ) : '' ) . '"';

	return '<div ' . $wrapper . '>' . $html . '</div>';
}

/**
 * Preload everything the editor card shows.
 */
function fwrsw_block_editor_data() {
	$s       = fwrsw_get_settings();
	$rows    = fwrsw_get_slides();
	$uploads = wp_upload_dir();
	$baseurl = trailingslashit( $uploads['baseurl'] ) . 'full-width-responsive-slider-wp/';

	$thumbs = array();
	foreach ( array_slice( $rows, 0, 6 ) as $row ) {
		$thumbs[] = esc_url_raw( $baseurl . $row['image_name'] );
	}

	$data = array(
		'count'       => count( $rows ),
		'thumbs'      => $thumbs,
		'engine'      => fwrsw_engine(),
		'effect'      => ( 'fade' === $s['ease'] ) ? 'fade' : 'slide',
		'height'      => intval( $s['height'] ),
		'autoplay'    => (bool) intval( $s['auto_slide'] ),
		'interval'    => intval( $s['auto_slide_interval'] ),
		'canManage'   => current_user_can( 'fwrsw_responsive_full_width_slider_view_images' ),
		'manageUrl'   => admin_url( 'admin.php?page=responsive_full_width_slider_wp_media_management' ),
		'settingsUrl' => admin_url( 'admin.php?page=responsive_full_width_slider_wp' ),
		'proUrl'      => fwrsw_pro_url( 'block-editor' ),
	);

	wp_add_inline_script( 'fwrsw-block', 'window.fwrswBlockData = ' . wp_json_encode( $data ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'fwrsw_block_editor_data' );
