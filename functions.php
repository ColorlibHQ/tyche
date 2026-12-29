<?php
/**
 * Tyche functions and definitions.
 *
 * @link    https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Tyche
 */

/**
 * Start Tyche theme framework
 */
require_once 'inc/class-tyche-autoloader.php';
$tyche = new Tyche();

if ( ! function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

/**
 * Make the newer spacing, card and button styles optional on existing stores.
 * WordPress can install this package directly over any earlier directory release.
 */
function tyche_register_appearance( $manager ) {
	$manager->add_setting(
		'tyche_design_refresh',
		array(
			'default'           => false,
			'sanitize_callback' => array( 'Tyche_Customizer_Fields', 'sanitize_checkbox' ),
		)
	);
	$manager->add_control(
		'tyche_design_refresh',
		array(
			'type'        => 'checkbox',
			'section'     => 'theme_options_general',
			'label'       => __( 'Use updated storefront styles', 'tyche' ),
			'description' => __( 'Preview the new spacing, typography, product cards and buttons. Leave this off to keep the classic appearance.', 'tyche' ),
		)
	);
}
add_action( 'customize_register', 'tyche_register_appearance', 30 );

/** Read the old string form of the search toggle without changing the saved value. */
function tyche_top_bar_search_setting( $value ) {
	if ( 'disabled' === $value || 'enabled' === $value ) {
		return 'enabled' === $value;
	}
	return $value;
}
add_filter( 'theme_mod_tyche_enable_top_bar_search', 'tyche_top_bar_search_setting' );

/** Child themes may still name the original dependency handles. Respect plugin registrations. */
function tyche_legacy_dependencies() {
	foreach ( array( 'jquery-zoom' => 'tyche-jquery-zoom', 'adsenseloader' => 'tyche-adsenseloader' ) as $old => $new ) {
		if ( ! wp_script_is( $old, 'registered' ) ) {
			wp_register_script( $old, false, array( $new ), null, true );
		}
	}
	foreach ( array( 'google-fonts' => 'tyche-fonts', 'font-awesome' => 'tyche-icons' ) as $old => $new ) {
		if ( ! wp_style_is( $old, 'registered' ) ) {
			wp_register_style( $old, false, array( $new ), null );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tyche_legacy_dependencies', 100 );

/**
 * Register legacy dependencies for child themes only. The parent never enqueues
 * the adapter. A child or plugin providing its own Owl library keeps precedence.
 */
function tyche_register_child_carousel() {
	if ( ! is_child_theme() ) {
		return;
	}
	if ( ! wp_script_is( 'owlCarousel', 'registered' ) ) {
		wp_register_script(
			'owlCarousel',
			get_template_directory_uri() . '/assets/js/child-carousel.js',
			array( 'jquery', 'tyche-carousel' ),
			wp_get_theme( get_template() )->get( 'Version' ),
			true
		);
	}
	foreach ( array( 'owlCarousel', 'owlCarousel-theme' ) as $handle ) {
		if ( ! wp_style_is( $handle, 'registered' ) ) {
			wp_register_style( $handle, false, array( 'tyche-components' ), null );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tyche_register_child_carousel', 20 );
