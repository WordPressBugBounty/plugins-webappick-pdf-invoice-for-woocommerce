<?php
/**
 * Removes TranslatePress's page markers from documents.
 *
 * @package Challan
 */

namespace Challan\Documents;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * TranslatePress wraps every translated text of a front-end request in
 * markers (`#!trpst#trp-gettext …#!trpen#`) and takes them out when the
 * page is sent. A document made during such a request (the invoice for the
 * order email, during the checkout) never passes through that last step,
 * so the markers printed on the PDF (CHL-26).
 *
 * The finished document is cleaned instead of switching the markers off
 * through `trp_skip_gettext_processing`: TranslatePress remembers that
 * filter's answer per text for the whole request, so texts used before the
 * document would keep their markers, and texts used after it would lose
 * the markers the shop page needs.
 *
 * @since 4.0.9
 */
final class TranslationMarkers {

	/**
	 * Remove the markers from a document.
	 *
	 * @param string $html Document HTML.
	 * @return string The same HTML without markers; unchanged when it has none.
	 */
	public static function strip( $html ) {
		$html = (string) $html;
		if ( false === stripos( $html, '#!trpst#' ) ) {
			return $html;
		}

		// Opening and closing marker, also with the escaped slash of JSON.
		$clean = preg_replace( '~#!trpst#\\\\?/?trp-gettext(?:\s*data-trpgettextoriginal=\d*)?\s*#!trpen#~i', '', $html );

		// Null: PCRE gave up on a very large document. Keep the document.
		return null === $clean ? $html : $clean;
	}
}
