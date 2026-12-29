/*jshint -W065 */
(function( $ ) {
  'use strict';
  var Tyche = {
    exists: function( e ) {
      return $( e ).length > 0;
    },

    initNumberFields: function() {
      $( '.quantity > input.qty' ).not( '[type="hidden"], [readonly], :disabled' ).each( function() {
        var input = $( this ).wrap( '<div class="styled-number"></div>' );
        input.before(
          $( '<button type="button" class="arrow-down incrementor" data-increment="down"><span class="dashicons dashicons-minus" aria-hidden="true"></span></button>' )
            .attr( 'aria-label', tycheHelper.decreaseQuantity )
        );
        input.after(
          $( '<button type="button" class="arrow-up incrementor" data-increment="up"><span class="dashicons dashicons-plus" aria-hidden="true"></span></button>' )
            .attr( 'aria-label', tycheHelper.increaseQuantity )
        );
      } );

      /**
       * Add/subtract from the input type number fields
       */
      $( '.styled-number > .incrementor' ).off( 'click.tycheQuantity' ).on( 'click.tycheQuantity', function( e ) {
        e.preventDefault();
        Tyche._calcValue( $( this ) );
      } );
    },

    initStyleSelects: function() {
      var selects = $( 'select' );

      $.each( selects, function() {
        if ( 'rating' === $( this ).attr( 'id' ) ) {
          return;
        }

        if ( $( this ).parent().hasClass( 'styled-select' ) ) {
          return;
        }

        if ( $( this ).parent().hasClass( 'value' ) ) {
          return;
        }

        $( this ).wrap( '<div class="styled-select"></div>' );
      } );
    },

    /**
     * Calculate the value of the input number fields
     *
     * @param el
     * @private
     */
    _calcValue: function( el ) {
      var input = el.siblings( 'input.qty' ).get( 0 );
      if ( ! input || input.disabled || input.readOnly ) {
        return;
      }
      var before = input.value;
      var up = el.attr( 'data-increment' ) === 'up';
      if ( input.type === 'number' && input.step !== 'any' && input.stepUp && input.stepDown ) {
        // Respect WooCommerce's variation-specific minimum, maximum and step.
        if ( up ) {
          input.stepUp();
        } else {
          input.stepDown();
        }
      } else {
        var next = Number( before ) + ( up ? 1 : -1 );
        if ( ! isFinite( next ) || next < Number( input.min || 0 ) || ( input.max && next > Number( input.max ) ) ) {
          return;
        }
        input.value = next;
      }
      if ( before !== input.value ) {
        $( input ).trigger( 'change' );
      }
    },

    /* ==========================================================================
     handleMobileMenu
     ========================================================================== */
    handleMobileMenu: function() {
      var MOBILEBREAKPOINT = 991;
      if ( $( window ).width() > MOBILEBREAKPOINT ) {

        $( '#mobile-menu' ).hide();
        $( '#mobile-menu-trigger' ).attr( 'aria-expanded', 'false' ).
            removeClass( 'mobile-menu-opened' ).
            addClass( 'mobile-menu-closed' );

      } else {

        if ( ! Tyche.exists( '#mobile-menu' ) ) {

          $( '#desktop-menu' ).clone().attr( {
            id: 'mobile-menu',
            'class': ''
          } ).insertAfter( '#site-navigation' );

          $( '#mobile-menu > li > a, #mobile-menu > li > ul > li > a' ).
              each( function() {
                var $t = $( this );
                if ( $t.next().hasClass( 'sub-menu' ) || $t.next().is( 'ul' ) ||
                    $t.next().is( '.sf-mega' ) ) {
                  $( '<button type="button" aria-expanded="false" class="fa-solid fa-angle-down mobile-menu-submenu-arrow mobile-menu-submenu-closed"></button>' )
                    .attr( 'aria-label', $t.text().trim() ).appendTo( $t );
                }
              } );

          $( '.mobile-menu-submenu-arrow' ).on( 'click', function( event ) {
            var $t = $( this );
            $t.attr( 'aria-expanded', String( $t.hasClass( 'mobile-menu-submenu-closed' ) ) );
            if ( $t.hasClass( 'mobile-menu-submenu-closed' ) ) {
              $t.removeClass( 'mobile-menu-submenu-closed fa-angle-down' ).
                  addClass( 'mobile-menu-submenu-opened fa-angle-up' ).
                  parent().
                  siblings( 'ul, .sf-mega' ).
                  slideDown( 300 );
            } else {
              $t.removeClass( 'mobile-menu-submenu-opened fa-angle-up' ).
                  addClass( 'mobile-menu-submenu-closed fa-angle-down' ).
                  parent().
                  siblings( 'ul, .sf-mega' ).
                  slideUp( 300 );
            }
            event.preventDefault();
          } );

          $( '#mobile-menu li, #mobile-menu li a, #mobile-menu ul' ).
              attr( 'style', '' );

        }

      }

    },

    /* ==========================================================================
     showHideMobileMenu
     ========================================================================== */

    showHideMobileMenu: function() {
      $( '#mobile-menu-trigger' ).on( 'click', function( event ) {

        var $t = $( this ),
            $n = $( '#mobile-menu' );

        $t.attr( 'aria-expanded', String( ! $t.hasClass( 'mobile-menu-opened' ) ) );
        if ( $t.hasClass( 'mobile-menu-opened' ) ) {
          $t.removeClass( 'mobile-menu-opened' ).
              addClass( 'mobile-menu-closed' );
          $n.slideUp( 300 );
        } else {
          $t.removeClass( 'mobile-menu-closed' ).
              addClass( 'mobile-menu-opened' );
          $n.slideDown( 300 );
        }
        event.preventDefault();

      } );

    },

    initMultiLang: function() {
      if ( $.fn.menu ) { $( '.tyche-multilang-menu' ).menu(); }
    },

    initZoom: function() {
      if ( ! $.fn.zoom ) { return; }
      $( '.tyche-product-image' ).zoom( {
		url: $( this ).find( 'img' ).attr( 'data-src' ),
		touch: false
      } );
    },

    initAdsenseLoader: function() {
      var selector = $( '.tyche-adsense' );
      if ( selector.length && $.fn.adsenseLoader ) {
        selector.adsenseLoader( {
          onLoad: function( $ad ) {
            $ad.addClass( 'adsense--loaded' );
          }
        } );
      }
    },

    updateCartTotals: function() {
      $( document.body ).on( 'added_to_cart removed_from_cart updated_cart_totals', function() {
        var topHeaderPrice = $( '.top-cart > a > span.price' );
        if ( ! topHeaderPrice.length ) { return; }
        var url = tycheHelper.ajaxURL;
        $.post( url, { 'action': 'tyche_update_totals' }, function( data ) {
          if ( data && undefined !== data.message ) {
            topHeaderPrice.text( data.message );
          }
        }, 'json' );

      });
    }

  };

  jQuery( document ).ready( function( $ ) {
    Tyche.initMultiLang();
    Tyche.handleMobileMenu();
    Tyche.showHideMobileMenu();
    Tyche.initStyleSelects();
    Tyche.initNumberFields();
    $( document.body ).on( 'updated_wc_div', Tyche.initNumberFields );
    if ( '1' === tycheHelper.initZoom ) {
      Tyche.initZoom();
    }
    Tyche.initAdsenseLoader();
    Tyche.updateCartTotals();
  } );

  jQuery( window ).on( 'resize', function() {
    Tyche.handleMobileMenu();
  } );
})( jQuery );
