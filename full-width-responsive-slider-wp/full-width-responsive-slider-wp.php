<?php
/*
 * Plugin Name: Full Width Slider – Responsive Hero, Banner & Image Slider
 * Plugin URI: https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/
 * Author URI: https://www.i13websolution.com
 * Description: Fast, responsive full-width hero and banner slider with captions, swipe, autoplay and a Gutenberg block.
 * Author: I Thirteen Web Solution
 * Version: 1.2.2
 * Requires at least: 6.0
 * Requires PHP: 7.1
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: full-width-responsive-slider-wp
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Pro includes everything in this plugin and uses the same function names, so the two must never run together.
 * If Pro is active, stand down; Pro shows this slider (it imports it on first run). Nothing is deleted.
 */
$fwrsw_pro_basename = 'full-width-responsive-slider-wp-pro/full-width-responsive-slider-wp.php';
$fwrsw_network      = is_multisite() ? (array) get_site_option( 'active_sitewide_plugins', array() ) : array();
if ( function_exists( 'fwrsw_print_responsive_full_width_slider_wp_func' ) || in_array( $fwrsw_pro_basename, (array) get_option( 'active_plugins', array() ), true ) || isset( $fwrsw_network[ $fwrsw_pro_basename ] ) ) {
	add_action(
		'admin_notices',
		function () {
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			if ( ! $screen || 'plugins' !== $screen->id ) {
				return;
			}
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Full Width Slider Pro is active, so the free version is paused. You can deactivate and delete the free version; your slides stay in Pro.', 'full-width-responsive-slider-wp' ) . '</p></div>';
		}
	);
	return;
}
unset( $fwrsw_pro_basename, $fwrsw_network );

define( 'FWRSW_VERSION', '1.2.2' );
define( 'FWRSW_FILE', __FILE__ );
define( 'FWRSW_DIR', plugin_dir_path( __FILE__ ) );
define( 'FWRSW_URL', plugin_dir_url( __FILE__ ) );
define( 'FWRSW_PRO_URL', 'https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/' );

// Everything else lives in the core file, loaded only after the guard above has passed.
require_once __DIR__ . '/full-width-responsive-slider-wp-core.php';
