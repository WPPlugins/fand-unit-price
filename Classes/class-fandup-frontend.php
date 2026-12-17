<?php
/**
 * Front-end display.
 *
 * @package FandUnitPrice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows the unit price on the single product page.
 * No style is imposed: the active theme stays in control.
 */
class Fandup_Frontend {

	/**
	 * Register hooks.
	 */
	public function register() {
		add_action( 'woocommerce_after_add_to_cart_form', array( $this, 'display_unit_price' ), 10 );
		add_filter( 'woocommerce_available_variation', array( $this, 'add_variation_data' ), 10, 3 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
	}

	/**
	 * Build the unit price HTML from the display format.
	 *
	 * @param float  $value  Unit price.
	 * @param string $label  Reference unit label.
	 * @param string $prefix Optional text before the price (for example "From").
	 * @return string
	 */
	public static function format_html( $value, $label, $prefix = '' ) {
		$html = str_replace(
			array( '{price}', '{unit}' ),
			array( wc_price( $value ), esc_html( $label ) ),
			esc_html( Fandup_Settings::get_format() )
		);

		if ( '' !== $prefix ) {
			$html = esc_html( $prefix ) . ' ' . $html;
		}

		return $html;
	}

	/**
	 * Output the unit price after the add to cart form.
	 */
	public function display_unit_price() {
		if ( ! is_singular( 'product' ) ) {
			return;
		}

		$product = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
		if ( ! $product instanceof WC_Product ) {
			$product = wc_get_product( get_the_ID() );
		}
		if ( ! $product instanceof WC_Product ) {
			return;
		}

		$html = '';

		if ( $product->is_type( 'variable' ) ) {
			$range = Fandup_Calculator::get_range( $product );
			if ( $range ) {
				$is_range = abs( $range['max'] - $range['min'] ) >= 0.005;
				$html     = self::format_html( $range['min'], $range['label'], $is_range ? __( 'From', 'fand-unit-price' ) : '' );
			}
			// Always output the container: the script fills it when a variation is selected.
			$output = '<p class="fandup-unit-price"' . ( '' === $html ? ' hidden' : '' ) . '>' . $html . '</p>';
		} else {
			$data = Fandup_Calculator::get_item_data( $product );
			if ( null === $data ) {
				return;
			}
			$output = '<p class="fandup-unit-price">' . self::format_html( $data['value'], $data['label'] ) . '</p>';
		}

		/**
		 * Filters the unit price HTML.
		 *
		 * @param string     $output  Output HTML.
		 * @param WC_Product $product Product.
		 */
		echo wp_kses_post( apply_filters( 'fandup_unit_price_html', $output, $product ) );
	}

	/**
	 * Add the unit price of a variation to its data, used by the script when it is selected.
	 *
	 * @param array                $data      Variation data.
	 * @param WC_Product           $product   Parent product.
	 * @param WC_Product_Variation $variation Variation.
	 * @return array
	 */
	public function add_variation_data( $data, $product, $variation ) {
		$item = Fandup_Calculator::get_item_data( $variation, $product );

		$data['fandup_html'] = $item ? wp_kses_post( self::format_html( $item['value'], $item['label'] ) ) : '';

		return $data;
	}

	/**
	 * Load the script on variable product pages only.
	 */
	public function enqueue_scripts() {
		if ( ! is_singular( 'product' ) ) {
			return;
		}

		$product = wc_get_product( get_the_ID() );
		if ( ! $product || ! $product->is_type( 'variable' ) ) {
			return;
		}

		wp_enqueue_script(
			'fandup-frontend',
			plugins_url( 'Assets/js/fandup-frontend.js', FANDUP_FILE ),
			array( 'jquery' ),
			FANDUP_VERSION,
			true
		);
	}
}
