<?php
/**
 * Unit price calculation.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Computes the unit price from the active price and the net quantity.
 */
class Fandup_Calculator {

	/**
	 * Net quantity and unit of a product or variation.
	 * A variation without its own quantity uses the parent values.
	 *
	 * @param WC_Product      $item   Product or variation.
	 * @param WC_Product|null $parent Parent product of a variation.
	 * @return array|null quantity and unit, or null when not set.
	 */
	public static function get_net( $item, $parent = null ) {
		$quantity = (float) $item->get_meta( FANDUP_META_QTY );
		$unit     = (string) $item->get_meta( FANDUP_META_UNIT );

		if ( $quantity <= 0 && $parent instanceof WC_Product ) {
			$quantity = (float) $parent->get_meta( FANDUP_META_QTY );
			$unit     = (string) $parent->get_meta( FANDUP_META_UNIT );
		}

		if ( $quantity <= 0 || ! Fandup_Units::is_valid( $unit ) ) {
			return null;
		}

		return array(
			'quantity' => $quantity,
			'unit'     => $unit,
		);
	}

	/**
	 * Unit price for a price and a net quantity.
	 *
	 * @param float  $price    Price to display.
	 * @param float  $quantity Net quantity.
	 * @param string $unit     Unit key.
	 * @return array|null value and label, or null when nothing should be shown.
	 */
	public static function compute( $price, $quantity, $unit ) {
		$price = (float) $price;
		if ( $price <= 0 ) {
			return null;
		}

		$reference = Fandup_Units::get_reference( Fandup_Units::get_family( $unit ) );
		$base      = Fandup_Units::to_base( $quantity, $unit );
		if ( $base <= 0 ) {
			return null;
		}

		// Quantity exactly equal to the reference unit: same as the total price, nothing to show.
		if ( abs( $base - $reference['base'] ) < 0.00001 ) {
			return null;
		}

		return array(
			'value' => $price / ( $base / $reference['base'] ),
			'label' => $reference['label'],
		);
	}

	/**
	 * Unit price of a simple product or of a variation.
	 *
	 * @param WC_Product      $item   Product or variation.
	 * @param WC_Product|null $parent Parent product of a variation.
	 * @return array|null
	 */
	public static function get_item_data( $item, $parent = null ) {
		$net = self::get_net( $item, $parent );
		if ( null === $net ) {
			return null;
		}

		return self::compute( wc_get_price_to_display( $item ), $net['quantity'], $net['unit'] );
	}

	/**
	 * Unit price range of a variable product.
	 * Returned only when every visible variation has a net quantity and they share the same reference unit.
	 *
	 * @param WC_Product $product Variable product.
	 * @return array|null min, max and label.
	 */
	public static function get_range( $product ) {
		$values = array();
		$label  = '';

		foreach ( $product->get_visible_children() as $variation_id ) {
			$variation = wc_get_product( $variation_id );
			if ( ! $variation ) {
				continue;
			}

			if ( null === self::get_net( $variation, $product ) ) {
				return null;
			}

			$data = self::get_item_data( $variation, $product );
			if ( null === $data ) {
				continue;
			}

			if ( '' !== $label && $label !== $data['label'] ) {
				return null;
			}

			$label    = $data['label'];
			$values[] = $data['value'];
		}

		if ( empty( $values ) ) {
			return null;
		}

		return array(
			'min'   => min( $values ),
			'max'   => max( $values ),
			'label' => $label,
		);
	}
}
