/**
 * Fand Unit Price: show the unit price of the selected variation.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var $box = $( '.fandup-unit-price' ).first();
		if ( ! $box.length ) {
			return;
		}

		var defaultHtml = $box.html();

		function reset() {
			$box.html( defaultHtml ).prop( 'hidden', ! defaultHtml );
		}

		$( document ).on( 'found_variation', '.variations_form', function ( event, variation ) {
			if ( variation && 'undefined' !== typeof variation.fandup_html ) {
				if ( variation.fandup_html ) {
					$box.html( variation.fandup_html ).prop( 'hidden', false );
				} else {
					// This variation has no unit price: hide the line instead of showing the range.
					$box.prop( 'hidden', true );
				}
			} else {
				reset();
			}
		} );

		$( document ).on( 'reset_data hide_variation', '.variations_form', reset );
	} );
}( jQuery ) );
