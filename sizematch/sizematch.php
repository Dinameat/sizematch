<?php
/**
 * Plugin Name:       SizeMatch Chart Helper
 * Description:       Lets shoppers compare their own height, weight and body measurements with the store's own size chart. Shows the matching size range and why. Runs in the browser; nothing the shopper types is sent or stored.
 * Plugin URI:        https://dinacloset.com
 * Version:           0.1.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            dinacloset.com
 * Author URI:        https://dinacloset.com
 * License:           GPL-2.0-or-later
 * Text Domain:       sizematch
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SIZEMATCH_VERSION', '0.1.1' );
define( 'SIZEMATCH_FILE', __FILE__ );
define( 'SIZEMATCH_OPTION', 'sizematch_charts' );
define( 'SIZEMATCH_DISCLAIMER_OPTION', 'sizematch_disclaimer' );
define( 'SIZEMATCH_CREDIT_OPTION', 'sizematch_show_credit' );
define( 'SIZEMATCH_CREDIT_URL', 'https://dinacloset.com' );

require_once __DIR__ . '/includes/charts.php';
require_once __DIR__ . '/includes/admin.php';
require_once __DIR__ . '/includes/frontend.php';
require_once __DIR__ . '/includes/woocommerce.php';

add_action(
	'plugins_loaded',
	function () {
		load_plugin_textdomain( 'sizematch', false, dirname( plugin_basename( SIZEMATCH_FILE ) ) . '/languages' );
	}
);
