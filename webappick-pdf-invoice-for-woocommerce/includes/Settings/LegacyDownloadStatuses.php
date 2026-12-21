<?php
/**
 * Read Challan Pro 4.5's customer-download list as order statuses.
 *
 * @package Challan
 */

namespace Challan\Settings;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * `wpifw_invoice_download_check_list` holds the order statuses whose
 * invoice a customer may download from My Account. Free 3.x stored
 * statuses ('processing', 'completed', 'on-hold'), plus the two special
 * values 'payment_complete' and 'always_allow'.
 *
 * Challan Pro 4.5 stored WooCommerce email IDs under the same option
 * ('customer_processing_order', 'customer_completed_order', …) and matched
 * them loosely: underscores read as dashes, and an order status was
 * allowed when a stored value contained it ('customer-completed-order'
 * contains 'completed'). Read with an exact match, such a list allows no
 * status, so stores upgraded from Pro 4.5 lost the My Account invoice
 * button (CHL-24).
 *
 * This class turns every stored value that is neither a registered order
 * status nor a special value into the statuses Pro 4.5 matched it to.
 * Values free 3.x stored pass through unchanged. It only converts what is
 * read; the stored option changes only when the shop owner saves the
 * setting.
 *
 * @since 4.0.8
 */
final class LegacyDownloadStatuses {

	/**
	 * Option name.
	 */
	const KEY = 'wpifw_invoice_download_check_list';

	/**
	 * Values that are not order statuses.
	 */
	const SPECIAL = array( 'payment_complete', 'always_allow' );

	/**
	 * The list as statuses and special values.
	 *
	 * @param array<mixed> $stored Stored list.
	 * @return array<int,string>
	 */
	public static function normalize( array $stored ) {
		$statuses = self::statuses();
		if ( empty( $statuses ) ) {
			return array_values( $stored );
		}

		$out = array();
		foreach ( $stored as $value ) {
			if ( ! is_string( $value ) || '' === $value ) {
				continue;
			}
			if ( in_array( $value, self::SPECIAL, true ) || in_array( $value, $statuses, true ) ) {
				$out[] = $value;
				continue;
			}

			// Pro 4.5's rule (is_current_status_checked()).
			$dashed = str_replace( '_', '-', $value );
			foreach ( $statuses as $status ) {
				if ( false !== strpos( $dashed, $status ) ) {
					$out[] = $status;
				}
			}
		}

		return array_values( array_unique( $out ) );
	}

	/**
	 * Registered order statuses without the 'wc-' prefix.
	 *
	 * @return array<int,string>
	 */
	private static function statuses() {
		if ( ! function_exists( 'wc_get_order_statuses' ) ) {
			return array();
		}

		$statuses = array();
		foreach ( array_keys( wc_get_order_statuses() ) as $status ) {
			$statuses[] = 'wc-' === substr( (string) $status, 0, 3 ) ? substr( (string) $status, 3 ) : (string) $status;
		}

		return $statuses;
	}
}
