<?php

$params['posts_per_page'] = 3;

$posts = Tyche_Helper::get_products( $params ); ?>

<div class="tyche-product-list-container">

	<div class="tyche-product-list">
		<?php
		while ( $posts->have_posts() ) :
			$posts->the_post();
			global $product;
			global $post;
			if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
				continue;
			}
			?>
			<div class="tyche-product <?php echo esc_attr( ! empty( $params['color'] ) ? $params['color'] : '' ); ?>">
				<div class="row">
					<div class="col-xs-6">
						<div class="tyche-product-image">

							<?php $this->product_image( $params['layout'] ); ?>
						</div>
					</div>
					<div class="col-xs-6">
						<div class="tyche-product-body text-left">
							<h3><?php woocommerce_template_loop_product_link_open(); ?><?php echo wp_kses_post( get_the_title() ); ?><?php woocommerce_template_loop_product_link_close(); ?></h3>

							<?php $price_html = $product->get_price_html(); ?>
							<?php if ( $price_html ) : ?>
								<span class="price"><?php echo $price_html; ?></span>
							<?php endif; ?>

							<?php woocommerce_template_loop_add_to_cart( array( 'tyche_widget_color' => $params['color'] ) ); ?>

						</div>
					</div>
				</div>
			</div>
		<?php endwhile; ?>
	</div>

</div>
