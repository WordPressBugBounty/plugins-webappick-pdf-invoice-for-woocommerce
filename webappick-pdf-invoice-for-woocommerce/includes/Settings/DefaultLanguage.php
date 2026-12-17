<?php
/**
 * Runs settings reads and writes in the store's default language.
 *
 * @package Challan
 */

namespace Challan\Settings;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The texts listed in wpml-config.xml are returned translated by
 * get_option() when the current language is not the default one. Documents
 * want that; the settings screen must not: it would show the translation
 * and save it over the original text.
 *
 * @since 4.0.7
 */
final class DefaultLanguage {

	/**
	 * Call a function with WPML or Polylang in its default language.
	 *
	 * Without them, or when the default language is already current, the
	 * function is simply called.
	 *
	 * @since 4.0.7
	 *
	 * @param callable $callback Function to call.
	 * @return mixed The function's return value.
	 */
	public static function run( callable $callback ) {
		// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's API.
		$default = (string) apply_filters( 'wpml_default_language', null );
		$current = (string) apply_filters( 'wpml_current_language', null );

		if ( '' === $default || '' === $current || $default === $current ) {
			return $callback();
		}

		// Polylang keeps its loaded string translations after the switch
		// (it answers WPML's hooks too), so give back the original text.
		$original = static function ( $translation, $text ) {
			return $text;
		};

		do_action( 'wpml_switch_language', $default );
		add_filter( 'gettext_pll_string', $original, PHP_INT_MAX, 2 );
		try {
			return $callback();
		} finally {
			remove_filter( 'gettext_pll_string', $original, PHP_INT_MAX );
			do_action( 'wpml_switch_language', $current );
		}
		// phpcs:enable
	}
}
