<?php
/**
 * Compatibility for child themes using the original Tyche_Kirki helper.
 * The parent theme registers its own controls through the native Customizer.
 *
 * @package Tyche
 */

defined( 'ABSPATH' ) || exit;

class Tyche_Kirki {
	private static $configs = array();
	private static $fields  = array();

	public static function tyche_on_iis() {
		return isset( $_SERVER['SERVER_SOFTWARE'] ) && false !== stripos( $_SERVER['SERVER_SOFTWARE'], 'microsoft-iis' );
	}

	public static function add_config( $config_id, $args = array() ) {
		self::$configs[ $config_id ] = $args;
		if ( is_callable( array( 'Kirki', 'add_config' ) ) ) {
			Kirki::add_config( $config_id, $args );
		}
	}

	public static function get_option( $config_id = '', $field_id = '' ) {
		if ( is_callable( array( 'Kirki', 'get_option' ) ) ) {
			return Kirki::get_option( $config_id, $field_id );
		}
		$default = isset( self::$fields[ $field_id ]['default'] ) ? self::$fields[ $field_id ]['default'] : '';
		$config  = isset( self::$configs[ $config_id ] ) ? self::$configs[ $config_id ] : array();
		if ( isset( $config['option_type'] ) && 'option' === $config['option_type'] ) {
			if ( empty( $config['option_name'] ) ) {
				return get_option( $field_id, $default );
			}
			$options = get_option( $config['option_name'], array() );
			return isset( $options[ $field_id ] ) ? $options[ $field_id ] : $default;
		}
		return get_theme_mod( $field_id, $default );
	}

	public static function add_panel( $id = '', $args = array() ) {
		self::register( 'add_panel', $id, $args );
	}

	public static function add_section( $id, $args = array() ) {
		self::register( 'add_section', $id, $args );
	}

	public static function add_field( $config_id, $args ) {
		if ( ! empty( $args['settings'] ) && is_string( $args['settings'] ) ) {
			self::$fields[ $args['settings'] ] = $args;
		}
		self::register( 'add_field', $config_id, $args );
	}

	/** Apply simple child colour rules without interpreting arbitrary CSS or loading fonts. */
	private static function enqueue_color( $config_id, $args ) {
		$value = self::get_option( $config_id, $args['settings'] );
		if ( ! is_string( $value ) || ! sanitize_hex_color( $value ) ) {
			return;
		}

		$css = '';
		foreach ( $args['output'] as $rule ) {
			if ( ! is_array( $rule ) || ! isset( $rule['element'], $rule['property'] ) || array_diff( array_keys( $rule ), array( 'element', 'property' ) ) ) {
				continue;
			}
			if ( ! in_array( $rule['property'], array( 'color', 'background-color', 'border-color' ), true ) ) {
				continue;
			}
			foreach ( (array) $rule['element'] as $selector ) {
				if ( is_string( $selector ) && preg_match( '/^[a-zA-Z0-9.#:_ ,>-]+$/D', $selector ) ) {
					$css .= $selector . '{' . $rule['property'] . ':' . $value . ';}';
				}
			}
		}
		if ( $css ) {
			wp_add_inline_style( 'tyche-style', $css );
		}
	}

	private static function register( $method, $id, $args ) {
		if ( is_callable( array( 'Kirki', $method ) ) ) {
			call_user_func( array( 'Kirki', $method ), $id, $args );
			return;
		}

		// The native fields helper writes only theme mods, never plugin options.
		if ( 'add_field' === $method && isset( self::$configs[ $id ]['option_type'] ) && 'option' === self::$configs[ $id ]['option_type'] ) {
			return;
		}
		// The parent slider control expects a specific image and caption schema.
		if ( 'add_field' === $method && isset( $args['type'], $args['fields']['image_bg'] ) && 'repeater' === $args['type'] ) {
			return;
		}
		if ( 'add_field' === $method && isset( $args['type'], $args['settings'], $args['output'] )
			&& 'color' === $args['type'] && is_string( $args['settings'] ) && is_array( $args['output'] ) ) {
			add_action(
				'wp_enqueue_scripts',
				static function () use ( $id, $args ) {
					self::enqueue_color( $id, $args );
				},
				20
			);
		}
		$register = static function () use ( $method, $id, $args ) {
			call_user_func( array( 'Tyche_Customizer_Fields', $method ), $id, $args );
		};
		if ( did_action( 'customize_register' ) && class_exists( 'Tyche_Customizer_Fields', false ) ) {
			$register();
		} else {
			add_action( 'customize_register', $register, 20 );
		}
	}
}
