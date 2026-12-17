<?php
/**
 * Plugin settings (WooCommerce > Settings > Products).
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reference units and display format.
 */
class Fandup_Settings {

	const DEFAULT_FORMAT = '{price} / {unit}';

	/**
	 * Register hooks.
	 */
	public function register() {
		add_filter( 'woocommerce_get_settings_products', array( $this, 'add_settings' ), 10, 2 );
		add_filter( 'woocommerce_admin_settings_sanitize_option_' . FANDUP_OPTION_MASS, array( $this, 'sanitize_mass_ref' ) );
		add_filter( 'woocommerce_admin_settings_sanitize_option_' . FANDUP_OPTION_VOLUME, array( $this, 'sanitize_volume_ref' ) );
		add_filter( 'woocommerce_admin_settings_sanitize_option_' . FANDUP_OPTION_FORMAT, array( $this, 'sanitize_format' ) );
	}

	/**
	 * Reference unit for weights: 'kg' (default) or '100g'.
	 *
	 * @return string
	 */
	public static function get_mass_ref() {
		return '100g' === get_option( FANDUP_OPTION_MASS, 'kg' ) ? '100g' : 'kg';
	}

	/**
	 * Reference unit for volumes: 'l' (default) or '100ml'.
	 *
	 * @return string
	 */
	public static function get_volume_ref() {
		return '100ml' === get_option( FANDUP_OPTION_VOLUME, 'l' ) ? '100ml' : 'l';
	}

	/**
	 * Display format, with the {price} and {unit} tags.
	 *
	 * @return string
	 */
	public static function get_format() {
		$format = (string) get_option( FANDUP_OPTION_FORMAT, self::DEFAULT_FORMAT );
		return false !== strpos( $format, '{price}' ) ? $format : self::DEFAULT_FORMAT;
	}

	/**
	 * Add the settings in the Products settings tab.
	 *
	 * @param array  $settings        Settings fields.
	 * @param string $current_section Current settings section.
	 * @return array
	 */
	public function add_settings( $settings, $current_section ) {
		if ( '' !== $current_section ) {
			return $settings;
		}

		$settings[] = array(
			'title' => __( 'Fand Unit Price', 'fand-unit-price' ),
			'desc'  => __( 'A product whose net quantity is exactly equal to the reference unit (for example 1 kg) shows no unit price, as it would be identical to the total price. Lengths are shown per metre and areas per square metre.', 'fand-unit-price' ),
			'type'  => 'title',
			'id'    => 'fandup_options',
		);
		$settings[] = array(
			'title'   => __( 'Price per weight', 'fand-unit-price' ),
			'desc'    => __( 'Reference unit for products measured in g or kg.', 'fand-unit-price' ),
			'id'      => FANDUP_OPTION_MASS,
			'type'    => 'select',
			'default' => 'kg',
			'options' => array(
				'kg'   => __( 'Per kilogram', 'fand-unit-price' ),
				'100g' => __( 'Per 100 g', 'fand-unit-price' ),
			),
		);
		$settings[] = array(
			'title'   => __( 'Price per volume', 'fand-unit-price' ),
			'desc'    => __( 'Reference unit for products measured in ml, cl or l.', 'fand-unit-price' ),
			'id'      => FANDUP_OPTION_VOLUME,
			'type'    => 'select',
			'default' => 'l',
			'options' => array(
				'l'     => __( 'Per litre', 'fand-unit-price' ),
				'100ml' => __( 'Per 100 ml', 'fand-unit-price' ),
			),
		);
		$settings[] = array(
			'title'   => __( 'Display format', 'fand-unit-price' ),
			'desc'    => __( 'Use {price} for the unit price and {unit} for the reference unit, for example {price} / {unit}.', 'fand-unit-price' ),
			'id'      => FANDUP_OPTION_FORMAT,
			'type'    => 'text',
			'default' => self::DEFAULT_FORMAT,
		);
		$settings[] = array(
			'type' => 'sectionend',
			'id'   => 'fandup_options',
		);

		return $settings;
	}

	/**
	 * Sanitize the weight reference.
	 *
	 * @param mixed $value Submitted value.
	 * @return string
	 */
	public function sanitize_mass_ref( $value ) {
		return '100g' === $value ? '100g' : 'kg';
	}

	/**
	 * Sanitize the volume reference.
	 *
	 * @param mixed $value Submitted value.
	 * @return string
	 */
	public function sanitize_volume_ref( $value ) {
		return '100ml' === $value ? '100ml' : 'l';
	}

	/**
	 * Sanitize the display format: it must contain the {price} tag.
	 *
	 * @param mixed $value Submitted value.
	 * @return string
	 */
	public function sanitize_format( $value ) {
		$value = sanitize_text_field( (string) $value );
		return false !== strpos( $value, '{price}' ) ? $value : self::DEFAULT_FORMAT;
	}
}
