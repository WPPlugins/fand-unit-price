<?php
/**
 * Plugin Name:       Fand Unit Price
 * Plugin URI:        https://fan-develop.fr/
 * Description:       Show the unit price (per kg, litre, metre or square metre) on WooCommerce product pages, calculated from the net quantity. Compatible with WCFM.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Fan-Develop
 * Author URI:        https://fan-develop.fr/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       fand-unit-price
 * Domain Path:       /languages
 * WC requires at least: 8.0
 * WC tested up to:   11.3
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FANDUP_VERSION', '1.0.0' );
define( 'FANDUP_FILE', __FILE__ );
define( 'FANDUP_PATH', plugin_dir_path( __FILE__ ) );
define( 'FANDUP_META_QTY', '_fandup_net_quantity' );
define( 'FANDUP_META_UNIT', '_fandup_net_unit' );
define( 'FANDUP_OPTION_MASS', 'fandup_mass_ref' );
define( 'FANDUP_OPTION_VOLUME', 'fandup_volume_ref' );
define( 'FANDUP_OPTION_FORMAT', 'fandup_format' );

require_once FANDUP_PATH . 'Classes/class-fandup-units.php';
require_once FANDUP_PATH . 'Classes/class-fandup-settings.php';
require_once FANDUP_PATH . 'Classes/class-fandup-calculator.php';
require_once FANDUP_PATH . 'Classes/class-fandup-admin.php';
require_once FANDUP_PATH . 'Classes/class-fandup-frontend.php';
require_once FANDUP_PATH . 'Classes/class-fandup-wcfm.php';
require_once FANDUP_PATH . 'Classes/class-fandup-plugin.php';

Fandup_Plugin::instance();
