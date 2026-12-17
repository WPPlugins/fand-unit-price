<?php
/**
 * Plugin bootstrap.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declares compatibility and starts the other classes.
 */
final class Fandup_Plugin {

	/**
	 * Single instance.
	 *
	 * @var Fandup_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the single instance.
	 *
	 * @return Fandup_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'before_woocommerce_init', array( $this, 'declare_compatibility' ) );

		( new Fandup_Settings() )->register();
		( new Fandup_Admin() )->register();
		( new Fandup_Frontend() )->register();
		( new Fandup_Wcfm() )->register();
	}

	/**
	 * Declare compatibility with WooCommerce High-Performance Order Storage.
	 */
	public function declare_compatibility() {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', FANDUP_FILE, true );
		}
	}
}
