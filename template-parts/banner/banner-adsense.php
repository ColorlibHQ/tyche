<?php
/**
 * Adsense Banner template
 *
 * @package Tyche
 */
$code = get_theme_mod( 'tyche_banner_adsense_code', '' );

/**
 * In case we don't have a code, we terminate here
 */
if ( ! is_string( $code ) || '' === trim( $code ) ) {
	return false;
}
// The bundled loader supplies the script. Keep the saved ad slot markup only.
$code = wp_kses_post( htmlspecialchars_decode( $code, ENT_QUOTES ) );
if ( false === stripos( $code, '<ins' ) ) {
	return false;
}
wp_enqueue_script( 'tyche-adsenseloader' );
?>
<div class="tyche-adsense">
	<?php
	echo wp_kses_post( $code );
	?>
	<p class="adsense__loading"><span><?php esc_html_e( 'Loading', 'tyche' ); ?></span></p>
</div>

