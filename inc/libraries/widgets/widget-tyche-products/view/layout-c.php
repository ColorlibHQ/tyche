<?php

$posts = Tyche_Helper::get_products( $params ); ?>

<div class="row tyche-product-slider-container">
	<div class="tyche-product-slider-navigation hidden-xs">
		<a class="prev" href="#"><i class="fa-solid fa-angle-left"></i></a>
		<a class="next" href="#"><i class="fa-solid fa-angle-right"></i></a>
	</div>
	<div class="col-xs-12">
		<div class="tyche-product-slider" data-attr-elements="4">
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
					<div class="tyche-product <?php echo esc_attr( ! empty( $params['color'] ) ? $params['color'] : '' ); ?>">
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
