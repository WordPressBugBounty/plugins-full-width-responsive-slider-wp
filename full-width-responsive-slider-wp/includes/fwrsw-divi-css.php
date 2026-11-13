<?php
/**
 * Divi style fixes (shared by the free and Pro plugins).
 *
 * Divi's theme and Divi Builder plugin restyle elements inside sliders (list bullets and padding, paragraph
 * padding, div/span resets). On Divi sites css/fwrsw-divi-fix.css re-asserts the slider's own styles. It is
 * added as a dependency of the slider's stylesheets, so it loads wherever they load: page head, footer
 * (shortcodes inside content) or the Divi Visual Builder.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Divi theme, Extra or the Divi Builder plugin active? */
function fwrsw_divi_detected() {
	if ( defined( 'ET_CORE_VERSION' ) || defined( 'ET_BUILDER_PLUGIN_VERSION' ) || defined( 'ET_BUILDER_VERSION' ) || class_exists( 'ET_Builder_Element', false ) ) {
		return true;
	}
	$theme = strtolower( (string) get_template() );
	return in_array( $theme, array( 'divi', 'extra' ), true );
}

function fwrsw_divi_css_fix() {
	if ( is_admin() || ! fwrsw_divi_detected() || ! (bool) apply_filters( 'fwrsw_divi_css_fix', true ) ) {
		return;
	}
	wp_register_style( 'fwrsw-divi-fix', FWRSW_URL . 'css/fwrsw-divi-fix.css', array(), fwrsw_asset_ver( 'css/fwrsw-divi-fix.css' ) );

	if ( function_exists( 'fwrsw_register_modern_assets' ) ) {
		fwrsw_register_modern_assets();
	}
	$styles = wp_styles();
	foreach ( array( 'fwrsw-modern', 'full-width-slider-wp' ) as $handle ) {
		if ( isset( $styles->registered[ $handle ] ) && ! in_array( 'fwrsw-divi-fix', $styles->registered[ $handle ]->deps, true ) ) {
			$styles->registered[ $handle ]->deps[] = 'fwrsw-divi-fix';
		}
	}

	// Divi 4 Visual Builder: modules render by AJAX after the page loads, so the styles must already be there.
	if ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) {
		wp_enqueue_style( 'fwrsw-divi-fix' );
		if ( ! function_exists( 'fwrsw_pro_enqueue_builder_preview_assets' ) ) {
			foreach ( array( 'fwrsw-modern', 'full-width-slider-wp', 'full-width-responsive-slider-entypo' ) as $handle ) {
				if ( wp_style_is( $handle, 'registered' ) ) {
					wp_enqueue_style( $handle );
				}
			}
			if ( wp_script_is( 'fwrsw-modern', 'registered' ) ) {
				wp_enqueue_script( 'fwrsw-modern' );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'fwrsw_divi_css_fix', 99 );
