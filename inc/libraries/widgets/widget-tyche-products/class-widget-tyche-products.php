<?php
/**
 * Products widget
 *
 * @package Tyche
 */

/**
 * Class Widget_Tyche_Products
 */
class Widget_Tyche_Products extends WP_Widget {

	/**
	 * Widget constructor
	 *
	 * @internal
	 */
	public function __construct() {
		/**
		 * Parent constructor
		 *
		 * @param string $id_base         Optional Base ID for the widget, lowercase and unique. If left empty,
		 *                                a portion of the widget's class name will be used Has to be unique.
		 * @param string $name            Name for the widget displayed on the configuration page.
		 * @param array  $widget_options  Optional. Widget options. See wp_register_sidebar_widget() for information
		 *                                on accepted arguments. Default empty array.
		 * @param array  $control_options Optional. Widget control options. See wp_register_widget_control() for
		 *                                information on accepted arguments. Default empty array.
		 */
		parent::__construct(
			'Tyche_Products',
			__( 'Tyche Products', 'tyche' ),
			array(
				'description'                 => esc_html__( 'Displays your products in the frontend through different layouts!', 'tyche' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * The actual frontend widget
	 *
	 * @param array $args
	 * @param array $instance
	 */
	public function widget( $args, $instance ) {
		$params   = $this->product_options( $instance );
		$filepath = dirname( __FILE__ ) . '/view/' . $params['layout'] . '.php';

		$args['before_widget'] = str_replace( 'class="', 'class="tyche-products ' . esc_attr( $params['color'] ) . ' ', $args['before_widget'] );

		if ( 'no' === $params['show_title'] || '' === $params['title'] ) {
			$args['before_widget'] = str_replace( 'class="tyche-products', 'class="tyche-products no-title', $args['before_widget'] );
		}

		echo $args['before_widget'];

		if ( 'yes' === $params['show_title'] ) {
			echo $args['before_title'] . wp_kses_post( $params['title'] ) . $args['after_title'];
		}

		if ( file_exists( $filepath ) ) {
			include $filepath;
			wp_reset_postdata();
		}

		echo $args['after_widget'];
	}

	/**
	 * Normalize legacy widget options consistently in the Customizer and on the storefront.
	 */
	private function product_options( $instance ) {
		$defaults = array(
			'order'        => 'DESC',
			'orderby'      => 'date',
			'title'        => '',
			'color'        => 'red',
			'show_title'   => 'yes',
			'cats'         => '',
			'show_rating'  => 'no',
			'layout'       => 'layout-a',
			'first_line'   => '',
			'second_line'  => '',
			'third_line'   => '',
			'button_link'  => '',
			'button_label' => '',
			'image'        => '',
		);

		$instance           = wp_parse_args( array_filter( (array) $instance, 'is_scalar' ), $defaults );
		$instance['layout'] = $this->valid_layout( $instance['layout'] );
		$instance['color']  = sanitize_html_class( $instance['color'] );
		return $instance;
	}

	/**
	 * Only bundled layouts may be included, including for previously saved widgets.
	 */
	private function valid_layout( $layout ) {
		return in_array( $layout, array( 'layout-a', 'layout-b', 'layout-c', 'layout-d' ), true ) ? $layout : 'layout-a';
	}

	/**
	 * Use WooCommerce's current thumbnail size and keep WordPress image loading hints.
	 */
	private function product_image( $layout ) {
		$list = 'layout-d' === $layout;
		if ( ! has_post_thumbnail() ) {
			$placeholder = $list ? 'image-placeholder-160x115.jpg' : 'product-placeholder.jpg';
			printf( '<img src="%s" alt="" />', esc_url( get_template_directory_uri() . '/assets/images/' . $placeholder ) );
			return;
		}

		$image = $list ? get_the_post_thumbnail( get_the_ID(), 'tyche-product-layout-c' ) : woocommerce_get_product_thumbnail();
		$zoom  = get_the_post_thumbnail_url( get_the_ID(), has_image_size( 'woocommerce_single' ) ? 'woocommerce_single' : 'shop_single' );
		if ( $zoom && false === strpos( $image, ' data-src=' ) ) {
			$image = str_replace( ' class=', ' data-src="' . esc_url( $zoom ) . '" class=', $image );
		}

		$attributes = array( 'data-srcset', 'data-src', 'srcset', 'sizes', 'src', 'class', 'alt', 'width', 'height', 'loading', 'decoding', 'fetchpriority' );
		echo wp_kses(
			$image,
			array(
				'img'      => array_fill_keys( $attributes, true ),
				'noscript' => array(),
			)
		);
	}

	/**
	 * Back-end widget form.
	 *
	 * @see WP_Widget::form()
	 *
	 * @param array $instance Previously saved values from database.
	 *
	 * @return string;
	 */
	function form( $instance ) {
		wp_enqueue_media();
		$version = wp_get_theme( get_template() )->get( 'Version' );
		wp_enqueue_style( 'tyche_media_upload_css', get_template_directory_uri() . '/inc/customizer/assets/css/upload-media.css', array(), $version );
		wp_enqueue_script( 'tyche_media_upload_js', get_template_directory_uri() . '/inc/customizer/assets/js/upload-media.js', array( 'jquery' ), $version );
		wp_localize_script(
			'tyche_media_upload_js', 'EpsilonWPUrls', array(
				'siteurl' => get_option( 'siteurl' ),
				'theme'   => get_template_directory_uri(),
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
			)
		);

		$instance = $this->product_options( $instance );

		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'tyche' ); ?>
				:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>"/>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_title' ) ); ?>"><?php esc_html_e( 'Show Title', 'tyche' ); ?>:</label>
			<select name="<?php echo esc_attr( $this->get_field_name( 'show_title' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'show_title' ) ); ?>" class="widefat" style="height: auto;">
				<option value="yes" <?php echo ( 'yes' === $instance['show_title'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Yes', 'tyche' ); ?>
				</option>
				<option value="no" <?php echo ( 'no' === $instance['show_title'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'No', 'tyche' ); ?>
				</option>
			</select>
		</p>

		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'cats' ) ); ?>"><?php esc_html_e( 'Categories', 'tyche' ); ?>
				:</label>
			<select name="<?php echo esc_attr( $this->get_field_name( 'cats' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'cats' ) ); ?>" class="widefat" style="height: auto;" size="">
				<option value="" <?php echo empty( $instance['cats'] ) ? 'selected="selected"' : ''; ?>><?php esc_html_e( '&ndash; Select a category &ndash;', 'tyche' ); ?></option>
				<?php
				$selected_term = get_term_by( 'name', $instance['cats'], 'product_cat' );
				$selected_slug = $selected_term ? $selected_term->slug : $instance['cats'];
				$categories    = get_terms( 'product_cat' );
				if ( is_wp_error( $categories ) ) {
					$categories = array();
				}

				foreach ( $categories as $category ) {
				?>
					<option value="<?php echo esc_attr( $category->name ); ?>" <?php selected( $category->slug, $selected_slug ); ?>><?php echo esc_html( $category->name ); ?></option>
				<?php } ?>
			</select>
		</p>

		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'color' ) ); ?>"><?php esc_html_e( 'Color', 'tyche' ); ?>
				:</label>
			<select name="<?php echo esc_attr( $this->get_field_name( 'color' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'color' ) ); ?>" class="widefat" style="height: auto;">
				<option value="primary" <?php echo ( 'primary' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Red', 'tyche' ); ?>
				</option>
				<option value="secondary" <?php echo ( 'secondary' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Beige', 'tyche' ); ?>
				</option>
				<option value="green" <?php echo ( 'green' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Green', 'tyche' ); ?>
				</option>
				<option value="blue" <?php echo ( 'blue' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Blue', 'tyche' ); ?>
				</option>
				<option value="light_blue" <?php echo ( 'light_blue' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Light Blue', 'tyche' ); ?>
				</option>
				<option value="black" <?php echo ( 'black' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Black', 'tyche' ); ?>
				</option>
				<option value="orange" <?php echo ( 'orange' === $instance['color'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Orange', 'tyche' ); ?>
				</option>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_rating' ) ); ?>">
									<?php
									esc_html_e( 'Show Product Rating', 'tyche' );
				?>
				:</label>
			<select name="<?php echo esc_attr( $this->get_field_name( 'show_rating' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'show_rating' ) ); ?>" class="widefat" style="height: auto;">
				<option value="yes" <?php echo ( 'yes' === $instance['show_rating'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'Yes', 'tyche' ); ?>
				</option>
				<option value="no" <?php echo ( 'no' === $instance['show_rating'] ) ? 'selected' : ''; ?>>
					<?php echo esc_html__( 'No', 'tyche' ); ?>
				</option>
			</select>
		</p>

		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'layout' ) ); ?>"><?php esc_html_e( 'Layout (banner position left/right/no banner/list)', 'tyche' ); ?>
				:</label>
		<div class="widget-layouts">
			<a href="javascript:void(0)" data-layout="layout-a" <?php echo ( 'layout-a' === $instance['layout'] ) ? 'class="selected"' : ''; ?>>
				<img src="<?php echo esc_url( get_template_directory_uri() ) . '/assets/images/layout-a.png'; ?>"/> </a>
			<a href="javascript:void(0)" data-layout="layout-b" <?php echo ( 'layout-b' === $instance['layout'] ) ? 'class="selected"' : ''; ?>>
				<img src="<?php echo esc_url( get_template_directory_uri() ) . '/assets/images/layout-b.png'; ?>"/> </a>
			<a href="javascript:void(0)" data-layout="layout-c" <?php echo ( 'layout-c' === $instance['layout'] ) ? 'class="selected"' : ''; ?>>
				<img src="<?php echo esc_url( get_template_directory_uri() ) . '/assets/images/layout-c.png'; ?>"/> </a>
			<a href="javascript:void(0)" data-layout="layout-d" <?php echo ( 'layout-d' === $instance['layout'] ) ? 'class="selected"' : ''; ?>>
				<img src="<?php echo esc_url( get_template_directory_uri() ) . '/assets/images/layout-d.png'; ?>"/> </a>
		</div>

		<select name="<?php echo esc_attr( $this->get_field_name( 'layout' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'layout' ) ); ?>" class="widefat layout-select hidden" style="height: auto;">
			<option value="layout-a" <?php echo ( 'layout-a' === $instance['layout'] ) ? 'selected' : ''; ?>>
				<?php echo esc_html__( 'Products with banner on the left side', 'tyche' ); ?>
			</option>
			<option value="layout-b" <?php echo ( 'layout-b' === $instance['layout'] ) ? 'selected' : ''; ?>>
				<?php echo esc_html__( 'Products with banner on the right side', 'tyche' ); ?>
			</option>
			<option value="layout-c" <?php echo ( 'layout-c' === $instance['layout'] ) ? 'selected' : ''; ?>>
				<?php echo esc_html__( 'Products without banner', 'tyche' ); ?>
			</option>
			<option value="layout-d" <?php echo ( 'layout-d' === $instance['layout'] ) ? 'selected' : ''; ?>>
				<?php echo esc_html__( 'Product list', 'tyche' ); ?>
			</option>
		</select>

		</p>

		<p class="tyche-media-control" data-delegate-container="<?php echo esc_attr( $this->get_field_id( 'image' ) ); ?>">
			<label for="<?php echo esc_attr( $this->get_field_id( 'image' ) ); ?>">
									<?php
									esc_html_e( 'Banner Image', 'tyche' );
				?>
				:</label>

			<?php echo wp_get_attachment_image( $instance['image'], 'full', false ); ?>

			<input type="hidden" name="<?php echo esc_attr( $this->get_field_name( 'image' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'image' ) ); ?>" value="<?php echo absint( $instance['image'] ); ?>" class="image-id">

			<button type="button" class="button upload-button"><?php esc_html_e( 'Choose Image', 'tyche' ); ?></button>
			<button type="button" class="button remove-button"><?php esc_html_e( 'Remove Image', 'tyche' ); ?></button>
		</p>


		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'first_line' ) ); ?>"><?php esc_html_e( 'Banner First Line', 'tyche' ); ?>
				:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'first_line' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'first_line' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['first_line'] ); ?>"/>
		</p>        <p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'second_line' ) ); ?>"><?php esc_html_e( 'Banner Second Line', 'tyche' ); ?>
				:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'second_line' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'second_line' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['second_line'] ); ?>"/>
		</p>        <p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'third_line' ) ); ?>"><?php esc_html_e( 'Banner Third Line', 'tyche' ); ?>
				:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'third_line' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'third_line' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['third_line'] ); ?>"/>
		</p>        <p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'button_link' ) ); ?>"><?php esc_html_e( 'Banner Button Link', 'tyche' ); ?>
				:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_link' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button_link' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['button_link'] ); ?>"/>
		</p>        <p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'button_label' ) ); ?>"><?php esc_html_e( 'Banner Button Label', 'tyche' ); ?>
				:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_label' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button_label' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['button_label'] ); ?>"/>
		</p>
		<?php

	}

	/**
	 * Sanitize widget form values as they are saved.
	 *
	 * @see WP_Widget::update()
	 *
	 * @param array $new_instance Values just sent to be saved.
	 * @param array $old_instance Previously saved values from database.
	 *
	 * @return array Updated safe values to be saved.
	 */
	function update( $new_instance, $old_instance ) {

		$instance     = $old_instance;
		$new_instance = array_filter( (array) $new_instance, 'is_scalar' );
		foreach ( array( 'title', 'show_title', 'cats', 'first_line', 'second_line', 'third_line', 'show_rating', 'button_label' ) as $key ) {
			if ( isset( $new_instance[ $key ] ) ) {
				$instance[ $key ] = wp_strip_all_tags( $new_instance[ $key ] );
			}
		}
		if ( isset( $new_instance['layout'] ) ) {
			$instance['layout'] = $this->valid_layout( $new_instance['layout'] );
		}
		if ( isset( $new_instance['color'] ) ) {
			$instance['color'] = sanitize_html_class( $new_instance['color'] );
		}
		if ( isset( $new_instance['button_link'] ) ) {
			$instance['button_link'] = esc_url_raw( $new_instance['button_link'] );
		}
		if ( isset( $new_instance['image'] ) ) {
			$instance['image'] = absint( $new_instance['image'] );
		}

		return $instance;
	}
}
