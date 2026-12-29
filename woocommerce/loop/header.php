<?php
/**
 * Keep Tyche's archive description above the title. The title floats beside the ordering controls.
 *
 * @package Tyche
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_archive_description' );

if ( apply_filters( 'woocommerce_show_page_title', true ) ) :
	?>
	<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
<?php endif; ?>
