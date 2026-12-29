<?php

class Tyche_Helper {

	/** Retain the top bar layout on WordPress versions before search form arguments. */
	public static $topbar_search = false;

	/**
	 * @param string $dirname 'foo-bar'
	 *
	 * @return string 'Foo_Bar'
	 */
	public static function dirname_to_classname( $dirname ) {
		$class_name = explode( '-', $dirname );
		$class_name = array_map( 'ucfirst', $class_name );
		$class_name = implode( '_', $class_name );

		return $class_name;
	}

	/**
	 * Render the site title for the selective refresh partial.
	 *
	 * @return void
	 */
	public static function customize_partial_blogname() {
		echo esc_html( get_option( 'blogname', 'Tyche' ) );
	}

	/**
	 * Render the site tagline for the selective refresh partial.
	 *
	 * @return void
	 */
	public static function customize_partial_blogdescription() {
		$description = get_bloginfo( 'description', 'display' );

		echo esc_html( $description );
	}

	/**
	 * Proxy function to return posts
	 *
	 * @param $args
	 *
	 * @return WP_Query
	 */
	public static function get_posts( $args ) {

		$atts = array(
			'cat'                 => $args['cats'],
			'posts_per_page'      => $args['limit'],
			'order'               => $args['order'],
			'offset'              => $args['offset'],
			'orderby'             => $args['orderby'],
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		return new WP_Query( $atts );
	}

	/**
	 * @param $args
	 *
	 * @return WP_Query
	 */
	public static function get_products( $args ) {
		$atts = array(
			'posts_per_page' => isset( $args['posts_per_page'] ) ? $args['posts_per_page'] : 10,
			'post_type'      => 'product',
		);

		$atts['no_found_rows'] = true;
		$atts['post_status']   = 'publish';

		// Earlier versions of the widget stored the display name rather than the slug.
		if ( isset( $args['cats'] ) && is_string( $args['cats'] ) && '' !== $args['cats'] ) {
			$category = get_term_by( 'name', $args['cats'], 'product_cat' );
			$atts['product_cat'] = $category ? $category->slug : $args['cats'];
		}

		if ( function_exists( 'wc_get_product_visibility_term_ids' ) ) {
			$visibility = wc_get_product_visibility_term_ids();
			$exclude    = array( $visibility['exclude-from-catalog'] );
			if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
				$exclude[] = $visibility['outofstock'];
			}
			$atts['tax_query'] = array(
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => array_filter( $exclude ),
					'operator' => 'NOT IN',
				),
			);
		}

		return new WP_Query( $atts );
	}

	/**
	 * Function to return a placeholder if the post has no thumbnail
	 *
	 * @param $id
	 *
	 * @return string
	 */
	public static function get_post_image( $id, $size ) {
		$image = get_template_directory_uri() . '/assets/images/picture_placeholder.jpg';
		if ( has_post_thumbnail( $id ) ) {
			$image = get_the_post_thumbnail_url( $id, $size );
		}

		return $image;
	}

	/**
	 * Helper function to echo the post information
	 *
	 * @param $id
	 *
	 * @return string
	 */
	public static function get_post_meta_without_date( $id ) {
		$author_id = (int) get_post_field( 'post_author', $id );
		$comments  = get_comments_number( $id );

		$html  = '<ul class="meta-list">';
		$html .= '<li class="post-author"><icon class="fa-solid fa-user"></icon> <a href="' . esc_url( get_author_posts_url( $author_id ) ) . '">' . esc_html( get_the_author_meta( 'user_nicename', $author_id ) ) . '</a></li>';
		$html .= '<li class="post-comments"> <span class="sep">/</span> <icon class="fa-solid fa-comments"></icon> <a href="' . esc_url( get_permalink( $id ) ) . '#comments">' . absint( $comments ) . '</a></li>';
		$html .= '</ul>';

		return $html;
	}

	/**
	 * @return array
	 */
	public static function check_archive() {

		$return = array(
			'type' => null,
			'id'   => null,
		);

		if ( is_category() ) {
			$return['type'] = 'category';
			$category       = get_category( get_query_var( 'cat' ) );
			$return['id']   = $category->cat_ID;
		}

		if ( is_tag() ) {
			$return['type'] = 'tags';
			$return['id']   = get_queried_object_id();
		}

		if ( is_day() ) {
			$return['type'] = 'day';
			$day            = get_query_var( 'day' );
			$return['id']   = $day;
		}

		if ( is_month() ) {
			$return['type'] = 'month';
			$month          = get_query_var( 'monthnum' );
			$return['id']   = $month;
		}

		if ( is_year() ) {
			$return['type'] = 'year';
			$year           = get_query_var( 'year' );
			$return['id']   = $year;
		}

		return $return;
	}

	/**
	 * Render the breadcrumbs with help of class-breadcrumbs.php
	 *
	 * @return void
	 */
	public static function add_breadcrumbs() {
		$breadcrumbs = new Tyche_Breadcrumbs();
		$breadcrumbs->get_breadcrumbs();
	}

	/**
	 * @return bool
	 */
	public static function on_iis() {
		$s_software = strtolower( $_SERVER['SERVER_SOFTWARE'] );
		if ( strpos( $s_software, 'microsoft-iis' ) !== false ) {
			return true;
		}

		return false;
	}

	/**
	 * Returns true if a blog has more than 1 category.
	 *
	 * @return bool
	 */
	public static function categorized_blog() {
		$all_the_cool_cats = get_transient( 'tyche_categories' );
		if ( false === $all_the_cool_cats ) {
			// Create an array of all the categories that are attached to posts.
			$all_the_cool_cats = get_categories(
				array(
					'fields'     => 'ids',
					'hide_empty' => 1,
					// We only need to know if there is more than one category.
					'number'     => 2,
				)
			);

			// Count the number of categories that are attached to the posts.
			$all_the_cool_cats = count( $all_the_cool_cats );

			set_transient( 'tyche_categories', $all_the_cool_cats );
		}

		if ( $all_the_cool_cats > 1 ) {
			// This blog has more than 1 category so tyche_categorized_blog should return true.
			return true;
		} else {
			// This blog has only 1 category so tyche_categorized_blog should return false.
			return false;
		}
	}

	/**
	 * Infinite scroll render for jetpack
	 */
	public static function infinite_scroll_render() {
		while ( have_posts() ) {
			the_post();
			if ( is_search() ) :
				get_template_part( 'template-parts/content', 'search' );
			else :
				get_template_part( 'template-parts/content', get_post_format() );
			endif;
		}
	}

	/**
	 * Post meta
	 */
	public static function post_meta() {
		?>
		<div class="date">
			<?php
			echo '<span class="day">' . esc_html( get_the_date( 'd' ) ) . '</span>';
			echo '<span class="month">' . esc_html( get_the_date( 'M' ) ) . '</span>';
			?>
		</div>
		<div class="title">
			<?php
			if ( is_single() ) :
				the_title( '<h1 class="entry-title">', '</h1>' );
			else :
				the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			endif;
			?>
		</div>
		<div class="meta">
			<?php
			$id       = get_the_ID();
			$comments = get_comments_number( $id );

			/*
			 * $authordata is only set up for entries that went through setup_postdata()
			 * with an author, so on a search page that also matches products it is
			 * false and reading ->ID off it warns on PHP 8. get_the_author_meta()
			 * answers the same question without the global, and the byline is dropped
			 * entirely when there is no author to name.
			 */
			$author_id = (int) get_the_author_meta( 'ID' );

			$html  = '<ul class="meta-list">';
			if ( $author_id ) {
				$html .= '<li class="post-author"><icon class="fa-solid fa-user"></icon> ' . esc_html__( 'By', 'tyche' ) . ' <a href="' . esc_url( get_author_posts_url( $author_id, get_the_author_meta( 'user_nicename' ) ) ) . '">' . esc_html( get_the_author_meta( 'display_name' ) ) . '</a></li>';
			}
			$html .= '<li class="post-comments"> <span class="sep">/</span> <icon class="fa-solid fa-comments"></icon> <a href="' . esc_url( get_permalink( $id ) ) . '#comments">' . absint( $comments ) . esc_html__( ' Comments', 'tyche' ) . '</a></li>';
			$html .= '</ul>';

			echo $html;
			?>
		</div>
		<?php
	}

	/**
	 * Entry footer
	 */
	public static function entry_footer() {
		$tags_list = get_the_tag_list( '', esc_html__( ' / ', 'tyche' ) );
		if ( ! empty( $tags_list ) ) {
			echo '<div class="entry-tags">' . esc_html__( 'TAGS: ', 'tyche' ) . $tags_list . '</div>';
		}
	}

	/**
	 * Check if you're in the posts page
	 *
	 * @return bool
	 */
	public static function is_posts_page() {
		return (int) get_queried_object_id() === (int) get_option( 'page_for_posts' );
	}

	/**
	 * Return true if you are on cart and account page
	 *
	 * @return bool
	 */
	public static function has_sidebar() {
		if ( class_exists( 'WooCommerce' ) ) {
			if ( is_cart() || is_account_page() || is_checkout() || is_checkout_pay_page() ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Get permalink of a certain page
	 *
	 * @param string $page
	 *
	 * @return bool
	 */
	public static function get_woocommerge_page( $page = '' ) {
		switch ( $page ) {
			case 'cart':
				return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : get_permalink( get_option( 'woocommerce_cart_page_id' ) );
			case 'account':
				return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : get_permalink( get_option( 'woocommerce_myaccount_page_id' ) );
			default:
				return false;
				break;
		}
	}

	/**
	 * Get attachment image
	 *
	 * @param $args
	 */
	public static function get_attachment_image( $args ) {
		$id  = intval( $args['attachment_id'] );
		$src = array(
			'img' => wp_get_attachment_image( $id, false ),
		);

		echo json_encode( $src );
		wp_die();
	}

	/**
	 * Get current language suffix
	 *
	 * @return string
	 */
	public static function get_current_language_suffix() {
		$suffix = '';

		// if wpml is active
		if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
			$suffix = '_' . ICL_LANGUAGE_CODE;
		}

		// if polylang is active
		if ( function_exists( 'pll_current_language' ) ) {
			$suffix = '_' . pll_current_language();
		}

		return $suffix;
	}

	/**
	 * Render an image that may be stored as an attachment id or as a bare URL.
	 *
	 * The customizer repeater stores attachment ids, which is what
	 * wp_get_attachment_image() wants. Every install that predates that change --
	 * the demo included -- stored the URL the media frame handed back instead, and
	 * passing one of those to wp_get_attachment_image() returns an empty string, so
	 * the slide collapses to nothing.
	 *
	 * A URL that belongs to this site is resolved back to its attachment so the
	 * markup still gets srcset and sizes; anything else falls back to a plain img.
	 *
	 * @param string|int $image Attachment id, or an image URL.
	 * @param string     $size  Registered image size.
	 * @param string     $alt   Alt text for the URL fallback.
	 *
	 * @return string
	 */
	public static function get_image_by_id_or_url( $image, $size, $alt = '' ) {
		if ( empty( $image ) ) {
			return '';
		}

		if ( is_numeric( $image ) ) {
			return wp_get_attachment_image( (int) $image, $size );
		}

		if ( ! is_string( $image ) ) {
			return '';
		}

		$id = attachment_url_to_postid( $image );
		if ( $id ) {
			return wp_get_attachment_image( $id, $size );
		}

		return sprintf(
			'<img src="%s" alt="%s" />',
			esc_url( $image ),
			esc_attr( $alt )
		);
	}

}
