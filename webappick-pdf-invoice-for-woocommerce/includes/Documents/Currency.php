<?php
/**
 * Prints each document in the currency of its order.
 *
 * @package Challan
 */

namespace Challan\Documents;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Documents ask WooCommerce for the symbol of the ORDER's currency. The
 * currency switcher FOX (formerly WOOCS) answers every such request with
 * the symbol, decimals and symbol position of the currency the current
 * visitor browses in, so a €61.63 order printed as £61.63 (CHL-27).
 *
 * While an order's document is made, FOX is put on the order's currency.
 * Only its in-memory value changes: `set_currency()` would also store the
 * currency for the visitor and change the shop for them.
 *
 * Without FOX nothing happens.
 *
 * @since 4.0.9
 */
final class Currency {

	/**
	 * Undo step for each begin() (innermost last); null when none is needed.
	 *
	 * @var array<int,callable|null>
	 */
	private static $stack = array();

	/**
	 * Switch to an order's currency. Pair every call with end().
	 *
	 * @param \WC_Order $order Order.
	 * @return \WC_Order The order to print, see reread().
	 */
	public static function begin( \WC_Order $order ) {
		$fox      = self::fox();
		$currency = (string) $order->get_currency();
		if ( null === $fox || '' === $currency ) {
			self::$stack[] = null;
			return $order;
		}

		$known    = (array) $fox->get_currencies();
		$previous = $fox->current_currency;
		$decimals = wc_get_price_decimals();
		if ( isset( $known[ $currency ] ) ) {
			$fox->current_currency = $currency;
			self::$stack[]         = static function () use ( $fox, $previous ) {
				$fox->current_currency = $previous;
			};
			return self::reread( $order, $decimals );
		}

		// FOX no longer has this currency (removed after the order, or over
		// the limit of its free version). Set to it, FOX would reset the
		// visitor to the default currency, so it is put on the shop's
		// currency (decimals, symbol position) and the symbol is corrected.
		if ( isset( $fox->default_currency, $known[ $fox->default_currency ] ) ) {
			$fox->current_currency = $fox->default_currency;
		}
		$symbol = static function ( $symbol, $asked = '' ) use ( $currency ) {
			if ( $asked !== $currency ) {
				return $symbol;
			}
			$symbols = function_exists( 'get_woocommerce_currency_symbols' ) ? get_woocommerce_currency_symbols() : array();
			return isset( $symbols[ $currency ] ) ? $symbols[ $currency ] : $currency . ' ';
		};
		add_filter( 'woocommerce_currency_symbol', $symbol, PHP_INT_MAX, 2 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce's filter.
		self::$stack[] = static function () use ( $fox, $previous, $symbol ) {
			$fox->current_currency = $previous;
			remove_filter( 'woocommerce_currency_symbol', $symbol, PHP_INT_MAX );
		};
		return self::reread( $order, $decimals );
	}

	/**
	 * Back to the currency before the last begin().
	 *
	 * @return void
	 */
	public static function end() {
		$undo = array_pop( self::$stack );
		if ( null !== $undo ) {
			$undo();
		}
	}

	/**
	 * WooCommerce rounds an order's total to the current decimals when it
	 * loads the order. Loaded while the visitor browses in a currency
	 * without decimals (yen), €61.63 became €62.00: read the order again
	 * now that the order's own currency is set. An order with unsaved
	 * changes is left as it is.
	 *
	 * @param \WC_Order $order    Order.
	 * @param int       $decimals Decimals the order was loaded with.
	 * @return \WC_Order
	 */
	private static function reread( \WC_Order $order, $decimals ) {
		if ( wc_get_price_decimals() <= $decimals || $order->get_id() < 1 || array() !== $order->get_changes() ) {
			return $order;
		}
		$class = get_class( $order );
		try {
			return new $class( $order->get_id() );
		} catch ( \Exception $e ) {
			return $order;
		}
	}

	/**
	 * FOX's main object, when the plugin is active.
	 *
	 * @return object|null
	 */
	private static function fox() {
		$fox = isset( $GLOBALS['WOOCS'] ) ? $GLOBALS['WOOCS'] : null;

		return is_object( $fox ) && isset( $fox->current_currency ) && is_callable( array( $fox, 'get_currencies' ) ) ? $fox : null;
	}
}
