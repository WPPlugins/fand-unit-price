<?php
/**
 * WCFM Frontend Manager integration.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Net quantity and unit fields in the WCFM product editor (Shipping tab and variations).
 */
class Fandup_Wcfm {

	/**
	 * Register hooks.
	 */
	public function register() {
		add_filter( 'wcfm_product_manage_fields_shipping', array( $this, 'add_fields' ), 50, 2 );
		add_action( 'after_wcfm_products_manage_meta_save', array( $this, 'save_fields' ), 50, 2 );
		add_filter( 'wcfm_product_manage_fields_variations', array( $this, 'add_variation_fields' ), 50, 4 );
		add_filter( 'wcfm_variation_edit_data', array( $this, 'add_variation_data' ), 50, 3 );
		add_filter( 'wcfm_product_variation_data_factory', array( $this, 'save_variation_fields' ), 50, 5 );
	}

	/**
	 * Product id from the Store Manager URL when WCFM does not pass it.
	 *
	 * @param int $product_id Product id given by WCFM, if any.
	 * @return int
	 */
	private function get_product_id( $product_id = 0 ) {
		$product_id = absint( $product_id );
		if ( $product_id ) {
			return $product_id;
		}

		global $wp;
		if ( isset( $wp->query_vars['wcfm-products-manage'] ) ) {
			$product_id = absint( $wp->query_vars['wcfm-products-manage'] );
		}
		if ( ! $product_id ) {
			$product_id = absint( get_query_var( 'wcfm-products-manage' ) );
		}

		return $product_id;
	}

	/**
	 * Add the fields in WCFM shipping tab.
	 *
	 * @param array $fields     Shipping fields.
	 * @param int   $product_id Product id.
	 * @return array
	 */
	public function add_fields( $fields, $product_id = 0 ) {
		if ( ! is_array( $fields ) ) {
			return $fields;
		}

		$product_id = $this->get_product_id( $product_id );
		$product    = $product_id ? wc_get_product( $product_id ) : null;
		$quantity   = $product ? $product->get_meta( FANDUP_META_QTY ) : '';
		$unit       = $product ? $product->get_meta( FANDUP_META_UNIT ) : '';
		if ( ! Fandup_Units::is_valid( $unit ) ) {
			$unit = 'g';
		}

		$new_fields = array(
			'fandup_net_quantity' => array(
				'label'       => __( 'Net quantity', 'fand-unit-price' ),
				'type'        => 'number',
				'class'       => 'wcfm-text wcfm_ele simple variable',
				'label_class' => 'wcfm_title wcfm_ele simple variable',
				'value'       => $quantity,
				'hints'       => __( 'Quantity contained in the product, for example 250 for a 250 g bag. Leave empty to hide the unit price.', 'fand-unit-price' ),
				'attributes'  => array(
					'step' => 'any',
					'min'  => '0',
				),
			),
			'fandup_net_unit'     => array(
				'label'       => __( 'Net quantity unit', 'fand-unit-price' ),
				'type'        => 'select',
				'class'       => 'wcfm-select wcfm_ele simple variable',
				'label_class' => 'wcfm_title wcfm_ele simple variable',
				'options'     => Fandup_Units::get_units(),
				'value'       => $unit,
				'dfvalue'     => $unit,
			),
		);

		return array_merge( $fields, $new_fields );
	}

	/**
	 * Save the fields.
	 *
	 * @param int   $product_id Product id.
	 * @param array $form_data  WCFM submitted form data.
	 */
	public function save_fields( $product_id, $form_data ) {
		$product = wc_get_product( $product_id );
		if ( ! $product || ! is_array( $form_data ) ) {
			return;
		}

		$quantity = isset( $form_data['fandup_net_quantity'] ) ? wc_format_decimal( wc_clean( $form_data['fandup_net_quantity'] ) ) : '';
		$unit     = isset( $form_data['fandup_net_unit'] ) ? sanitize_key( $form_data['fandup_net_unit'] ) : '';

		if ( '' === $quantity || (float) $quantity <= 0 || ! Fandup_Units::is_valid( $unit ) ) {
			$product->delete_meta_data( FANDUP_META_QTY );
			$product->delete_meta_data( FANDUP_META_UNIT );
		} else {
			$product->update_meta_data( FANDUP_META_QTY, $quantity );
			$product->update_meta_data( FANDUP_META_UNIT, $unit );
		}

		$product->save_meta_data();
	}

	/**
	 * Add the fields at the end of variation fields so native WCFM fields keep their labels.
	 *
	 * @param array $fields Variation fields.
	 * @return array
	 */
	public function add_variation_fields( $fields ) {
		if ( ! is_array( $fields ) ) {
			return $fields;
		}

		$new_fields = array(
			'fandup_net_quantity' => array(
				'label'       => __( 'Net quantity', 'fand-unit-price' ),
				'type'        => 'number',
				'class'       => 'wcfm-text wcfm_ele variable variable-subscription',
				'label_class' => 'wcfm_title wcfm_ele variable variable-subscription',
				'attributes'  => array(
					'step' => 'any',
					'min'  => '0',
				),
				'hints'       => __( 'Leave empty to use the parent product values.', 'fand-unit-price' ),
			),
			'fandup_net_unit'     => array(
				'label'       => __( 'Net quantity unit', 'fand-unit-price' ),
				'type'        => 'select',
				'options'     => Fandup_Units::get_units(),
				'class'       => 'wcfm-select wcfm_ele variable variable-subscription',
				'label_class' => 'wcfm_title wcfm_ele variable variable-subscription',
			),
		);

		return array_merge( $fields, $new_fields );
	}

	/**
	 * Fill the variation fields with the saved values.
	 *
	 * @param array $variations       Variations data.
	 * @param int   $variation_id     Variation id.
	 * @param int   $variation_id_key Index of the variation in the form.
	 * @return array
	 */
	public function add_variation_data( $variations, $variation_id, $variation_id_key ) {
		$variation = $variation_id ? wc_get_product( $variation_id ) : null;
		if ( ! $variation || ! is_array( $variations ) ) {
			return $variations;
		}

		$unit = (string) $variation->get_meta( FANDUP_META_UNIT );

		$variations[ $variation_id_key ]['fandup_net_quantity'] = $variation->get_meta( FANDUP_META_QTY );
		$variations[ $variation_id_key ]['fandup_net_unit']     = Fandup_Units::is_valid( $unit ) ? $unit : 'g';

		return $variations;
	}

	/**
	 * Save the variation fields.
	 *
	 * @param array $variation_data Variation data being saved.
	 * @param int   $product_id     Parent product id.
	 * @param int   $variation_id   Variation id.
	 * @param array $variations     Submitted data of this variation.
	 * @return array
	 */
	public function save_variation_fields( $variation_data, $product_id, $variation_id, $variations ) {
		unset( $product_id );

		$variation = wc_get_product( $variation_id );
		if ( ! $variation || ! is_array( $variations ) || ! isset( $variations['fandup_net_quantity'] ) ) {
			return $variation_data;
		}

		$quantity = wc_format_decimal( wc_clean( $variations['fandup_net_quantity'] ) );
		$unit     = isset( $variations['fandup_net_unit'] ) ? sanitize_key( $variations['fandup_net_unit'] ) : '';

		if ( '' === $quantity || (float) $quantity <= 0 || ! Fandup_Units::is_valid( $unit ) ) {
			$variation->delete_meta_data( FANDUP_META_QTY );
			$variation->delete_meta_data( FANDUP_META_UNIT );
		} else {
			$variation->update_meta_data( FANDUP_META_QTY, $quantity );
			$variation->update_meta_data( FANDUP_META_UNIT, $unit );
		}

		$variation->save_meta_data();

		return $variation_data;
	}
}