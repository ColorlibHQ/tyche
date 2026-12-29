/**
 * Support Tyche 1.1.x child scripts that named owlCarousel as a dependency.
 * Only Tyche's hero and product rows are handled. Their initialization and
 * responsive layout already belong to carousel.js and components.css.
 */
( function ( $ ) {
	'use strict';

	if ( $.fn.owlCarousel ) {
		return;
	}

	function move( element, action, index ) {
		var detail;
		if ( action === 'next' || action === 'prev' ) {
			detail = { direction: action === 'next' ? 1 : -1 };
		} else if ( action === 'to' && Number.isInteger( Number( index ) ) ) {
			detail = { index: Number( index ) };
		} else {
			return;
		}
		element.dispatchEvent( new CustomEvent( 'tyche-slide', { detail: detail } ) );
	}

	var targets = '#main-slider, .tyche-product-slider';
	$( document ).on( 'next.owl.carousel prev.owl.carousel to.owl.carousel', targets, function ( event, index ) {
		if ( event.namespace === 'carousel.owl' && event.target === this ) {
			move( this, event.type, index );
		}
	} );

	$.fn.owlCarousel = function ( action, index ) {
		if ( typeof action === 'string' ) {
			this.filter( targets ).each( function () {
				move( this, action, index );
			} );
		}
		return this;
	};
}( jQuery ) );
