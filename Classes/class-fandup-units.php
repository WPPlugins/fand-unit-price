<?php
/**
 * Supported units and conversions.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Net quantity units: g, kg, ml, cl, l, cm, m and m².
 */
class Fandup_Units {

	/**
	 * Unit definitions: family and factor to the family base unit (kg, l, m, m²).
	 *
	 * @return array
	 */
	private static function definitions() {
		return array(
			'g'  => array( 'mass', 0.001 ),
			'kg' => array( 'mass', 1 ),
			'ml' => array( 'volume', 0.001 ),
			'cl' => array( 'volume', 0.01 ),
			'l'  => array( 'volume', 1 ),
			'cm' => array( 'length', 0.01 ),
			'm'  => array( 'length', 1 ),
			'm2' => array( 'area', 1 ),
		);
	}

	/**
	 * Units shown in the product editors (key => symbol).
	 *
	 * @return array
	 */
	public static function get_units() {
		return array(
			'g'  => 'g',
			'kg' => 'kg',
			'ml' => 'ml',
			'cl' => 'cl',
			'l'  => 'l',
			'cm' => 'cm',
			'm'  => 'm',
			'm2' => 'm²',
		);
	}

	/**
	 * Is this a supported unit?
	 *
	 * @param string $unit Unit key.
	 * @return bool
	 */
	public static function is_valid( $unit ) {
		return isset( self::definitions()[ $unit ] );
	}

	/**
	 * Family of a unit: mass, volume, length or area.
	 *
	 * @param string $unit Unit key.
	 * @return string
	 */
	public static function get_family( $unit ) {
		$defs = self::definitions();
		return isset( $defs[ $unit ] ) ? $defs[ $unit ][0] : '';
	}

	/**
	 * Convert a quantity to the base unit of its family (kg, l, m or m²).
	 *
	 * @param float  $quantity Quantity.
	 * @param string $unit     Unit key.
	 * @return float
	 */
	public static function to_base( $quantity, $unit ) {
		$defs = self::definitions();
		return isset( $defs[ $unit ] ) ? (float) $quantity * $defs[ $unit ][1] : 0.0;
	}

	/**
	 * Reference unit of a family, from the settings.
	 *
	 * @param string $family mass, volume, length or area.
	 * @return array base (size of the reference in base units) and label.
	 */
	public static function get_reference( $family ) {
		switch ( $family ) {
			case 'mass':
				return '100g' === Fandup_Settings::get_mass_ref()
					? array( 'base' => 0.1, 'label' => '100 g' )
					: array( 'base' => 1.0, 'label' => 'kg' );
			case 'volume':
				return '100ml' === Fandup_Settings::get_volume_ref()
					? array( 'base' => 0.1, 'label' => '100 ml' )
					: array( 'base' => 1.0, 'label' => 'l' );
			case 'length':
				return array( 'base' => 1.0, 'label' => 'm' );
			default:
				return array( 'base' => 1.0, 'label' => 'm²' );
		}
	}
}
