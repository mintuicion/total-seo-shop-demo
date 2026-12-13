<?php
/**
 * Plugin Name:       Total SEO Shop (Demo)
 * Description:       DEMO: reduced features, works for 14 days after the first run. WooCommerce extras: DNI/NIE/CIF, PDF invoices, abandoned cart e-mails, wishlist and Google Merchant / Meta product feed. Add-on for Total SEO.
 * Version:           0.18.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Plugin URI:        https://mintuicion.com
 * Author:            Juan Jiménez-Castellanos Carmona (Mintuicion)
 * Author URI:        https://mintuicion.com
 * License:           Evaluation use only (see LICENSE)
 * Text Domain:       total-seo
 * Domain Path:       /languages
 *
 * @package TotalSEO
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'TSEO_SHOP_VERSION' ) ) {
	return; // Already loaded from the complete bundle or another folder.
}

define( 'TSEO_SHOP_VERSION', '0.18.0' );
define( 'TSEO_SHOP_FILE', __FILE__ );
define( 'TSEO_SHOP_DIR', plugin_dir_path( __FILE__ ) );
define( 'TSEO_SHOP_URL', plugin_dir_url( __FILE__ ) );

// WordPress may load this plugin before the core: everything here is just registering filters.
if ( ! class_exists( 'TotalSEO\\Loader', false ) ) {
	require __DIR__ . '/src/Loader.php';
}
TotalSEO\Loader::add( __DIR__ . '/src/' );
TotalSEO\Demo::init( array( 'woocart', 'wishlist', 'feed' ), array(  ) );
TotalSEO\Pkg\Shop::init( __FILE__ );

register_activation_hook( __FILE__, array( 'TotalSEO\\Pkg\\Shop', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'TotalSEO\\Pkg\\Shop', 'deactivate' ) );
