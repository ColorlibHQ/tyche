<?php
/**
 * Read both the Kirki and native Customizer slider formats without rewriting theme mods.
 *
 * @package Tyche
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

class Tyche_Slider {
	/**
	 * Before the native Customizer, only Kirki sites showed a demo on an empty page.
	 * Saved slides remain usable if Kirki is removed.
	 */
	public static function enabled_by_default() {
		$key = 'tyche_slider_bg' . Tyche_Helper::get_current_language_suffix();
		return class_exists( 'Kirki' ) || ! empty( self::rows( get_theme_mod( $key, array() ) ) );
	}

	/**
	 * Accept attachment IDs and Kirki URLs. A null result rejects an invalid edit.
	 */
	public static function image( $value ) {
		if ( '' === $value || 0 === $value || '0' === $value ) {
			return '';
		}
		if ( ( is_int( $value ) || is_string( $value ) ) && preg_match( '/^[0-9]+$/D', $value ) ) {
			return absint( $value );
		}
		if ( is_string( $value ) && preg_match( '#^(?:https?://|/)#i', $value ) ) {
			$url = esc_url_raw( $value, array( 'https', 'http' ) );
			return $url ? $url : null;
		}
		return null;
	}

	/**
	 * Keep old bare icon slugs and strip the extra prefix saved by native controls.
	 */
	public static function icon( $value ) {
		return is_string( $value ) ? sanitize_html_class( preg_replace( '/^(?:dashicons-)+/', '', $value ) ) : '';
	}

	/**
	 * A flat default represents a single row. Kirki also submitted URL-encoded JSON.
	 * Skip damaged rows when reading. Reject the entire edit on malformed input so
	 * that a failed decode never silently clears the saved slider.
	 *
	 * @return array|null
	 */
	public static function rows( $value, $strict = false ) {
		if ( is_string( $value ) ) {
			$value = trim( $value );
			if ( preg_match( '/^%(?:5b|7b)/i', $value ) ) {
				$value = rawurldecode( $value );
			}
			// json_decode() would otherwise interpret an empty object as a request to clear all slides.
			if ( preg_match( '/^\{\s*\}$/', $value ) ) {
				return $strict ? null : array();
			}
			$value = json_decode( $value, true );
		}
		if ( ! is_array( $value ) ) {
			return $strict ? null : array();
		}
		if ( array_key_exists( 'image_bg', $value ) ) {
			$value = array( $value );
		}
		$rows = array();
		foreach ( $value as $row ) {
			if ( ! is_array( $row ) || ! isset( $row['image_bg'] ) || count( $row ) !== count( array_filter( $row, 'is_scalar' ) ) ) {
				if ( $strict ) {
					return null;
				}
				continue;
			}
			$row['image_bg'] = self::image( $row['image_bg'] );
			if ( null === $row['image_bg'] ) {
				if ( $strict ) {
					return null;
				}
				continue;
			}
			$rows[] = $row;
		}
		return $rows;
	}
}
