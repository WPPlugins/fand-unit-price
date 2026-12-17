<?php
/**
 * WooCommerce product editor integration.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Net quantity and unit fields on products (Shipping tab) and variations.
 */
class Fandup_Admin {

	/**
	 * Register hooks.
	 */
	public function register() {
		add_action( 'woocommerce_product_options_shipping_product_data', array( $this, 'render_product_fields' ) );
		add_action( 'woocommerce_admin_process_product_object', array( $this, 'save_product_fields' ) );

		add_action( 'woocommerce_product_after_variable_attributes', array( $this, 'render_variation_fields' ), 10, 3 );
		add_action( 'woocommerce_save_product_variation', array( $this, 'save_variation_fields' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Enqueue admin stylesheet and positioning script on product edit screens.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'product' !== $screen->id ) {
			return;
		}

		wp_enqueue_style(
			'fandup-admin',
			plugins_url( 'Assets/css/fandup-admin.css', FANDUP_FILE ),
			array(),
			FANDUP_VERSION
		);

		wp_enqueue_script( 'jquery' );
		wp_add_inline_script(
			'jquery',
			'jQuery( function ( $ ) {
				function insertBeforeCustoms( $container, $section ) {
					var $customsHeading = $container.find( "strong, h2, h3, h4, p, div" ).filter( function () {
						var $el = $( this );
						if ( $el.closest( ".fandup-shipping-group, .fandup-variation-section" ).length ) {
							return false;
						}
						return $.trim( $el.text() ) === "Douane";
					} ).first();

					if ( $customsHeading.length ) {
						var $target = $customsHeading.closest( ".options_group, .form-row, div" );
						if ( $target.length && $target[0] !== $section[0] ) {
							$section.insertBefore( $target.first() );
							return true;
						}
					}

					return false;
				}

				function positionFandupShippingBlock() {
					var $shippingTab = $( "#shipping_product_data" );
					var $section     = $shippingTab.find( ".fandup-shipping-group" ).first();
					if ( ! $shippingTab.length || ! $section.length ) {
						return;
					}

					if ( insertBeforeCustoms( $shippingTab, $section ) ) {
						return;
					}

					var $shippingClass = $shippingTab.find( "select[name=\"_shipping_class\"]" ).closest( ".form-field, p" );
					if ( $shippingClass.length ) {
						$section.insertAfter( $shippingClass.first() );
					}
				}

				function positionFandupVariationBlocks( context ) {
					var $scope = context ? $( context ) : $( "#woocommerce-product-data" );

					$scope.find( ".fandup-variation-section" ).each( function () {
						var $section   = $( this );
						var $variation = $section.closest( ".woocommerce_variation" );
						if ( ! $variation.length ) {
							return;
						}

						if ( insertBeforeCustoms( $variation, $section ) ) {
							return;
						}

						var $shippingClass = $variation.find( "select[name^=\"variable_shipping_class\"]" ).closest( ".form-row" );
						if ( $shippingClass.length ) {
							$section.insertAfter( $shippingClass.first() );
						}
					} );
				}

				positionFandupShippingBlock();
				positionFandupVariationBlocks();

				$( "#woocommerce-product-data" ).on( "woocommerce_variations_loaded woocommerce_variations_added", function () {
					positionFandupVariationBlocks();
				} );
			} );'
		);
	}
	
	/**
	 * Net quantity and unit, below the shipping class and above Customs.
	 */
	public function render_product_fields() {
		if ( ! is_admin() ) {
			return;
		}
		echo '<div class="options_group fandup-shipping-group">';
		echo '<h4>' . esc_html__( 'Net quantity', 'fand-unit-price' ) . '</h4>';

		woocommerce_wp_text_input(
			array(
				'id'                => FANDUP_META_QTY,
				'label'             => __( 'Net quantity', 'fand-unit-price' ),
				'description'       => __( 'Quantity contained in the product, for example 250 for a 250 g bag. Leave empty to hide the unit price.', 'fand-unit-price' ),
				'desc_tip'          => true,
				'type'              => 'number',
				'data_type'         => 'decimal',
				'custom_attributes' => array(
					'step' => 'any',
					'min'  => '0',
				),
			)
		);

		woocommerce_wp_select(
			array(
				'id'      => FANDUP_META_UNIT,
				'label'   => __( 'Net quantity unit', 'fand-unit-price' ),
				'options' => Fandup_Units::get_units(),
			)
		);

		echo '</div>';
	}

	/**
	 * Is the current request a genuine WooCommerce product save?
	 *
	 * @return bool
	 */
	private function is_valid_request() {
		$meta_nonce = isset( $_POST['woocommerce_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ) : '';
		if ( $meta_nonce && wp_verify_nonce( $meta_nonce, 'woocommerce_save_data' ) ) {
			return true;
		}

		$security = isset( $_POST['security'] ) ? sanitize_text_field( wp_unslash( $_POST['security'] ) ) : '';
		return $security && wp_verify_nonce( $security, 'save-variations' );
	}

	/**
	 * Save the product fields through the product object (works with HPOS).
	 *
	 * @param WC_Product $product Product being saved.
	 */
	public function save_product_fields( $product ) {
		if ( ! $this->is_valid_request() ) {
			return;
		}

		$raw_qty = '';
		if ( isset( $_POST[ FANDUP_META_QTY ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in is_valid_request().
			$raw_qty = sanitize_text_field( wp_unslash( $_POST[ FANDUP_META_QTY ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in is_valid_request().
		}

		$quantity = '' !== $raw_qty ? wc_format_decimal( $raw_qty ) : 0;
		$unit     = isset( $_POST[ FANDUP_META_UNIT ] ) ? sanitize_key( wp_unslash( $_POST[ FANDUP_META_UNIT ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in is_valid_request().

		if ( '' === $quantity || (float) $quantity <= 0 || ! Fandup_Units::is_valid( $unit ) ) {
			$product->delete_meta_data( FANDUP_META_QTY );
			$product->delete_meta_data( FANDUP_META_UNIT );
			return;
		}

		$product->update_meta_data( FANDUP_META_QTY, $quantity );
		$product->update_meta_data( FANDUP_META_UNIT, $unit );
	}

	/**
	 * Net quantity and unit on each variation, below shipping class and above Customs.
	 *
	 * @param int     $loop           Variation index.
	 * @param array   $variation_data Variation data.
	 * @param WP_Post $variation      Variation post.
	 */
	public function render_variation_fields( $loop, $variation_data, $variation ) {
		if ( ! is_admin() ) {
			return;
		}
		unset( $variation_data );

		$item     = wc_get_product( $variation->ID );
		$quantity = $item ? $item->get_meta( FANDUP_META_QTY ) : '';
		$unit     = $item ? $item->get_meta( FANDUP_META_UNIT ) : '';

		echo '<div class="fandup-variation-section form-row form-row-full">';
		echo '<p class="form-row form-row-full fandup-variation-title"><strong>' . esc_html__( 'Net quantity', 'fand-unit-price' ) . '</strong></p>';

		woocommerce_wp_text_input(
			array(
				'id'                => FANDUP_META_QTY . '_' . $loop,
				'name'              => FANDUP_META_QTY . '[' . $loop . ']',
				'value'             => $quantity,
				'label'             => __( 'Net quantity', 'fand-unit-price' ),
				'description'       => __( 'Leave empty to use the parent product values.', 'fand-unit-price' ),
				'desc_tip'          => true,
				'type'              => 'number',
				'wrapper_class'     => 'form-row form-row-first',
				'custom_attributes' => array(
					'step' => 'any',
					'min'  => '0',
				),
			)
		);

		woocommerce_wp_select(
			array(
				'id'            => FANDUP_META_UNIT . '_' . $loop,
				'name'          => FANDUP_META_UNIT . '[' . $loop . ']',
				'value'         => $unit,
				'label'         => __( 'Net quantity unit', 'fand-unit-price' ),
				'options'       => Fandup_Units::get_units(),
				'wrapper_class' => 'form-row form-row-last',
			)
		);

		echo '</div>';
	}

	/**
	 * Save the variation fields.
	 *
	 * @param int $variation_id Variation id.
	 * @param int $index        Variation index in the submitted form.
	 */
	public function save_variation_fields( $variation_id, $index ) {
		if ( ! $this->is_valid_request() ) {
			return;
		}

		$variation = wc_get_product( $variation_id );
		if ( ! $variation ) {
			return;
		}

		$raw_qty = '';
		if ( isset( $_POST[ FANDUP_META_QTY ][ $index ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in is_valid_request().
			$raw_qty = sanitize_text_field( wp_unslash( $_POST[ FANDUP_META_QTY ][ $index ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in is_valid_request().
		}

		$quantity = '' !== $raw_qty ? wc_format_decimal( $raw_qty ) : 0;
		$unit     = isset( $_POST[ FANDUP_META_UNIT ][ $index ] ) ? sanitize_key( wp_unslash( $_POST[ FANDUP_META_UNIT ][ $index ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in is_valid_request().

		if ( '' === $quantity || (float) $quantity <= 0 || ! Fandup_Units::is_valid( $unit ) ) {
			$variation->delete_meta_data( FANDUP_META_QTY );
			$variation->delete_meta_data( FANDUP_META_UNIT );
		} else {
			$variation->update_meta_data( FANDUP_META_QTY, $quantity );
			$variation->update_meta_data( FANDUP_META_UNIT, $unit );
		}

		$variation->save_meta_data();
	}
}