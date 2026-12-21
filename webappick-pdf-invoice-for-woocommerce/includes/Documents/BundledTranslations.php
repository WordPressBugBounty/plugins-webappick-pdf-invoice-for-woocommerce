<?php
/**
 * Bundled translations fill the gaps of the installed ones.
 *
 * @package Challan
 */

namespace Challan\Documents;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * When a language has a WordPress.org translation pack, WordPress loads
 * that pack and never reads the translation shipped in the plugin's
 * languages/ folder. A text the pack lacks then prints in English, even
 * though the bundled file translates it (CHL-23: Dutch invoices printed
 * "Order Number" while the bundled nl_NL file has "Bestelnummer").
 *
 * This fills only those gaps: a Challan text that is still untranslated
 * after WordPress, Loco Translate and any other source had their turn
 * takes the bundled translation for the current language, if there is
 * one. Translations from any other source always win.
 */
final class BundledTranslations {

	/**
	 * Challan's text domain.
	 */
	const DOMAIN = 'webappick-pdf-invoice-for-woocommerce';

	/**
	 * Loaded bundled files per locale; false when there is none.
	 *
	 * @var array<string,\MO|false>
	 */
	private static $files = array();

	/**
	 * Hook in, after other translation filters.
	 *
	 * @return void
	 */
	public static function register() {
		add_filter( 'gettext', array( __CLASS__, 'gettext' ), 20, 3 );
		add_filter( 'gettext_with_context', array( __CLASS__, 'gettext_with_context' ), 20, 4 );
		add_filter( 'ngettext', array( __CLASS__, 'ngettext' ), 20, 5 );
	}

	/**
	 * Fill an untranslated text.
	 *
	 * @param string $translation Translation so far.
	 * @param string $text        Original text.
	 * @param string $domain      Text domain.
	 * @return string
	 */
	public static function gettext( $translation, $text, $domain ) {
		if ( self::DOMAIN !== $domain || $translation !== $text ) {
			return $translation;
		}
		$mo = self::file();

		return $mo ? $mo->translate( $text ) : $translation;
	}

	/**
	 * Fill an untranslated text with a context.
	 *
	 * @param string $translation Translation so far.
	 * @param string $text        Original text.
	 * @param string $context     Context.
	 * @param string $domain      Text domain.
	 * @return string
	 */
	public static function gettext_with_context( $translation, $text, $context, $domain ) {
		if ( self::DOMAIN !== $domain || $translation !== $text ) {
			return $translation;
		}
		$mo = self::file();

		return $mo ? $mo->translate( $text, $context ) : $translation;
	}

	/**
	 * Fill an untranslated singular/plural text.
	 *
	 * @param string $translation Translation so far.
	 * @param string $single      Singular text.
	 * @param string $plural      Plural text.
	 * @param int    $number      Count.
	 * @param string $domain      Text domain.
	 * @return string
	 */
	public static function ngettext( $translation, $single, $plural, $number, $domain ) {
		if ( self::DOMAIN !== $domain || ( $translation !== $single && $translation !== $plural ) ) {
			return $translation;
		}
		$mo = self::file();

		return $mo ? $mo->translate_plural( $single, $plural, $number ) : $translation;
	}

	/**
	 * The bundled translation file for the current language.
	 *
	 * @return \MO|false
	 */
	private static function file() {
		$locale = self::locale();
		if ( '' === $locale || 'en_US' === $locale ) {
			return false;
		}
		if ( ! array_key_exists( $locale, self::$files ) ) {
			self::$files[ $locale ] = false;
			$path                   = CHALLAN_PATH . 'languages/' . self::DOMAIN . '-' . $locale . '.mo';
			if ( is_readable( $path ) && class_exists( '\MO' ) ) {
				$mo = new \MO();
				if ( $mo->import_from_file( $path ) ) {
					self::$files[ $locale ] = $mo;
				}
			}
		}

		return self::$files[ $locale ];
	}

	/**
	 * The language WordPress translates into right now: the switched
	 * locale while a document prints in another language.
	 *
	 * @return string
	 */
	private static function locale() {
		if ( function_exists( 'is_locale_switched' ) && is_locale_switched() ) {
			return (string) get_locale();
		}

		return function_exists( 'determine_locale' ) ? (string) determine_locale() : (string) get_locale();
	}
}
