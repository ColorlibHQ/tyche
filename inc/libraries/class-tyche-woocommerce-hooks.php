<?php
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Class Tyche_Hooks
 */
class Tyche_WooCommerce_Hooks {

	/**
	 * Keep the widget colour without replacing WooCommerce's stock and product type classes.
	 */
	public function widget_button_color( $args ) {
		if ( isset( $args['tyche_widget_color'], $args['class'] ) ) {
			$args['class'] .= ' ' . sanitize_html_class( $args['tyche_widget_color'] );
			unset( $args['tyche_widget_color'] );
		}
		return $args;
	}

	/**
	 * Put the cart icon back on loop add-to-cart buttons.
	 *
	 * This used to be a full copy of woocommerce/loop/add-to-cart.php whose only change
	 * was the icon. Overriding the template froze it at WooCommerce 3.3 and cost the
	 * button the aria-describedby support core added in 9.2; a filter adds the icon and
	 * leaves the template to WooCommerce.
	 *
	 * @param string     $html    Button markup.
	 * @param WC_Product $product Product.
	 *
	 * @return string
	 */
	public function loop_add_to_cart_icon( $html, $product ) {
		unset( $product );

		// Older child templates and extensions may already include Tyche's cart icon.
		if ( ! is_string( $html ) || false !== strpos( $html, 'fa-shopping-cart' ) || false !== strpos( $html, 'fa-cart-shopping' ) ) {
			return $html;
		}

		return preg_replace(
			'/(<a\\b[^>]*>)/',
			'$1<span class="fa-solid fa-cart-shopping" aria-hidden="true"></span> ',
			$html,
			1
		);
	}

	/**
	 * Use WooCommerce's translated link text as the coupon button name.
	 * Leave older markup and custom controls without visible text alone.
	 */
	public function checkout_coupon_message( $message ) {
		if ( ! is_string( $message ) || false === strpos( $message, 'aria-label=' ) || ! method_exists( 'WP_HTML_Tag_Processor', 'next_token' ) ) {
			return $message;
		}

		$html = new WP_HTML_Tag_Processor( $message );
		if ( ! $html->next_tag( array( 'tag_name' => 'A', 'class_name' => 'showcoupon' ) )
			|| 'button' !== $html->get_attribute( 'role' )
			|| 'woocommerce-checkout-form-coupon' !== $html->get_attribute( 'aria-controls' )
			|| null === $html->get_attribute( 'aria-label' )
			|| ! $html->set_bookmark( 'coupon' )
			|| ! $html->next_token() || '#text' !== $html->get_token_type()
			|| '' === trim( $html->get_modifiable_text() )
			|| ! $html->next_token() || ! $html->is_tag_closer() || 'A' !== $html->get_tag()
			|| ! $html->seek( 'coupon' ) ) {
			return $message;
		}

		$html->remove_attribute( 'aria-label' );
		return $html->get_updated_html();
	}

	/**
	 * Tyche_WooCommerce_Hooks constructor.
	 */
	public function __construct() {
		/**
		 * Remove actions
		 */
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper' );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end' );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price' );
		remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination' );

		/**
		 * Change order of these hooks
		 */
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		add_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 30 );
		add_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 20 );

		/**
		 * Add actions
		 */
		add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 25 );
		add_action( 'woocommerce_after_shop_loop', array( $this, 'pagination' ), 10 );
		add_action( 'after_setup_theme', array( $this, 'wpcom_setup' ) );

		/**
		 * Add Filters
		 */
		add_filter( 'woocommerce_checkout_coupon_message', array( $this, 'checkout_coupon_message' ), 5 );
		add_filter( 'loop_shop_columns', array( $this, 'loop_columns' ) );
		add_filter( 'woocommerce_loop_add_to_cart_args', array( $this, 'widget_button_color' ) );
		add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'loop_add_to_cart_icon' ), 10, 2 );
		add_filter( 'loop_shop_per_page', array( $this, 'loop_products' ), 20 );

		/**
		 * Add ajax functionality
		 */
		add_action(
			'wp_ajax_tyche_update_totals', array(
				$this,
				'tyche_update_totals',
			)
		);
		add_action(
			'wp_ajax_nopriv_tyche_update_totals', array(
				$this,
				'tyche_update_totals',
			)
		);
	}

	/**
	 * Legacy opt-in callback. Theme switches must preserve the store's registration policy.
	 */
	public function add_registration_on_login() {
		global $pagenow;

		if ( ! isset( $_GET['activated'] ) || 'themes.php' !== $pagenow ) {
			return;
		}

		update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	}

	/**
	 * Legacy opt-in callback. Theme switches must preserve the store's image settings.
	 */
	public function change_image_dimensions() {
		global $pagenow;

		if ( ! isset( $_GET['activated'] ) || 'themes.php' !== $pagenow ) {
			return;
		}

		$catalog   = array(
			'width'  => '255',
			'height' => '320',
			'crop'   => 1,
		);
		$single    = array(
			'width'  => '540',
			'height' => '500',
			'crop'   => 1,
		);
		$thumbnail = array(
			'width'  => '65',
			'height' => '75',
			'crop'   => 0,
		);

		// Image sizes
		update_option( 'shop_catalog_image_size', $catalog );
		update_option( 'shop_single_image_size', $single );
		update_option( 'shop_thumbnail_image_size', $thumbnail );
	}

	/**
	 * If we have a sidebar, create a 3 column layout instead of 4
	 *
	 * @return int
	 */
	public function loop_columns() {
		$layout = get_theme_mod( 'tyche_shop_layout', 'fullwidth' );

		if ( is_active_sidebar( 'shop-sidebar' ) && 'fullwidth' !== $layout ) {
			return absint( get_theme_mod( 'tyche_shop_sidebar_columns', 3 ) );
		}

		return absint( get_theme_mod( 'tyche_shop_full_width_columns', 4 ) );
	}

	/**
	 * Select how many products we will show on shop pages
	 *
	 * @return int
	 */
	public function loop_products() {
		$layout = get_theme_mod( 'tyche_shop_layout', 'fullwidth' );

		if ( is_active_sidebar( 'shop-sidebar' ) && 'fullwidth' !== $layout ) {
			return absint( get_theme_mod( 'tyche_shop_sidebar_products', 12 ) );
		}

		return absint( get_theme_mod( 'tyche_shop_full_width_products', 12 ) );
	}

	/**
	 * Get cart total
	 *
	 * @return float|string|int
	 */
	public static function get_cart_total() {
		if ( function_exists( 'WC' ) && WC()->cart ) {
			return WC()->cart->get_total( false );
		}

		return 0;
	}

	/**
	 * WP Commerce Setup
	 */
	public function wpcom_setup() {
		global $themecolors;

		// Set theme colors for third party services.
		if ( ! isset( $themecolors ) ) {
			$themecolors = array(
				'bg'     => '',
				'border' => '',
				'text'   => '',
				'link'   => '',
				'url'    => '',
			);
		}
	}

	public function pagination() {

		if ( is_singular() ) {
			return;
		}

		global $wp_query;

		/**
		 * Stop execution if there`s only 1 page
		 */
		if ( $wp_query->max_num_pages <= 1 ) {
			return;
		}

		$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
		$max   = intval( $wp_query->max_num_pages );

		/**
		 * Add current page to the array
		 */
		if ( $paged >= 1 ) {
			$links[] = $paged;
		}

		/**
		 * Add the pages around the current page to the array
		 */
		if ( $paged >= 3 ) {
			$links[] = $paged - 1;
			$links[] = $paged - 2;
		}

		if ( ( $paged + 2 ) <= $max ) {
			$links[] = $paged + 2;
			$links[] = $paged + 1;
		}

		echo '<div class="row text-center"><ul class="tyche-pager">' . "\n";

		/**
		 * Previous Post Link
		 */
		if ( get_previous_posts_link() ) {
			printf( '<li>%s</li>' . "\n", get_previous_posts_link( '<span class="fa-solid fa-arrow-left-long"></span> <span class="pager-text prev">' . esc_html__( 'PREV', 'tyche' ) . '</span>' ) );
		}

		/**
		 * Link to first page, plus ellipses if necessary
		 */
		if ( ! in_array( 1, $links ) ) {
			$class = 1 == $paged ? ' class="active"' : '';

			printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( 1 ) ), '1' );

			if ( ! in_array( 2, $links ) ) {
				echo '<li>…</li>';
			}
		}

		/**
		 * Link to current page, plus 2 pages in either direction if necessary
		 */
		sort( $links );
		foreach ( (array) $links as $link ) {
			$class = $paged == $link ? ' class="active"' : '';
			printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $link ) ), $link );
		}

		/**
		 * Link to last page, plus ellipses if necessary
		 */
		if ( ! in_array( $max, $links ) ) {
			if ( ! in_array( $max - 1, $links ) ) {
				echo '<li>…</li>' . "\n";
			}

			$class = $paged == $max ? ' class="active"' : '';
			printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $max ) ), $max );
		}

		/**
		 * Next Post Link
		 */
		if ( get_next_posts_link() ) {
			printf( '<li>%s</li>' . "\n", get_next_posts_link( '<span class="pager-text right">' . esc_html__( 'NEXT', 'tyche' ) . '</span> <span class="fa-solid fa-arrow-right-long"></span>' ) );
		}

		echo '</ul></div>' . "\n";

	}

	/**
	 * Ajax function to update cart totals
	 */
	public function tyche_update_totals() {
		wp_send_json(
			array(
				'status'  => true,
				'message' => self::get_cart_total(),
			)
		);
	}

}
