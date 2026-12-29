<?php


$posts           = Tyche_Helper::get_products( $params ); ?>

<div class="row tyche-product-slider-container">
	<div class="tyche-product-slider-navigation hidden-xs">
		<a class="prev" href="#"><i class="fa-solid fa-angle-left"></i></a>
		<a class="next" href="#"><i class="fa-solid fa-angle-right"></i></a>
	</div>
	<?php $image = wp_get_attachment_image_src( $params['image'], 'full' ); ?>
	<div class="col-sm-3 hidden-xs">
		<div class="tyche-banner"
			<?php echo ! empty( $image[0] ) ? 'style="background-image:url(' . esc_url( $image[0] ) . ')"' : ''; ?>>
			<div class="tyche-banner-caption">
				<?php if ( ! empty( $params['first_line'] ) ) : ?>
					<span class="first_line"> <?php echo esc_html( $params['first_line'] ); ?> </span>
				<?php endif; ?>
				<?php if ( ! empty( $params['second_line'] ) ) : ?>
					<span class="second_line"> <?php echo esc_html( $params['second_line'] ); ?> </span>
				<?php endif; ?>
				<?php if ( ! empty( $params['third_line'] ) ) : ?>
					<span class="third_line"> <?php echo esc_html( $params['third_line'] ); ?> </span>
				<?php endif; ?>
				<?php if ( ! empty( $params['button_label'] ) && ! empty( $params['button_link'] ) ) : ?>
					<a href="<?php echo esc_url( $params['button_link'] ); ?>"><?php echo esc_html( $params['button_label'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="col-sm-9 col-xs-12">
		<div class="tyche-product-slider" data-attr-elements="3">
			<?php
			while ( $posts->have_posts() ) :
				$posts->the_post();
				global $product;
				global $post;
				if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
					continue;
				}
				?>
				<div class="item">
					<div class="tyche-product <?php echo ! empty( $params['color'] ) ? esc_attr( $params['color'] ) : ''; ?>">
						<div class="tyche-product-image">
							<?php if ( $product->is_on_sale() ) : ?>

								<?php echo apply_filters( 'woocommerce_sale_flash', '<span class="onsale">' . esc_html__( 'Sale!', 'tyche' ) . '</span>', $post, $product ); ?>

							<?php endif; ?>

							<?php $this->product_image( $params['layout'] ); ?>
						</div>
						<div class="tyche-product-body">
							<h3><?php woocommerce_template_loop_product_link_open(); ?><?php echo wp_kses_post( get_the_title() ); ?><?php woocommerce_template_loop_product_link_close(); ?></h3>
							<?php if ( 'yes' === $params['show_rating'] ) : ?>
								<?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
							<?php endif; ?>

							<?php $price_html = $product->get_price_html(); ?>
							<?php if ( $price_html ) : ?>
								<span class="price"><?php echo $price_html; ?></span>
							<?php endif; ?>

							<?php woocommerce_template_loop_add_to_cart( array( 'tyche_widget_color' => $params['color'] ) ); ?>

						</div>

					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
