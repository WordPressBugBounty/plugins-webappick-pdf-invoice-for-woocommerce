<?php
/**
 * The document labels, as literal translation calls.
 *
 * @package Challan
 */

namespace Challan\Documents;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Documents print their labels through one helper that translates a
 * variable (v1's label scheme, kept for the `woo_invoice_filter_template_label`
 * filter). Translation tools cannot read a variable, so these labels were
 * missing from the WordPress.org template, the .pot and Loco Translate
 * (CHL-23). Listing them here as literal calls makes them translatable;
 * the list also covers the labels Challan Pro prints in this text domain.
 *
 * Nothing calls this at runtime except the tests, which check that every
 * label a renderer prints is listed.
 */
final class LabelStrings {

	/**
	 * Every document label, English => translated.
	 *
	 * @return array<string,string>
	 */
	public static function all() {
		return array(
			// Addresses and contact lines.
			'Billing'                 => __( 'Billing', 'webappick-pdf-invoice-for-woocommerce' ),
			'Shipping'                => __( 'Shipping', 'webappick-pdf-invoice-for-woocommerce' ),
			'Phone'                   => __( 'Phone', 'webappick-pdf-invoice-for-woocommerce' ),
			'Email'                   => __( 'Email', 'webappick-pdf-invoice-for-woocommerce' ),
			'Refund Address'          => __( 'Refund Address', 'webappick-pdf-invoice-for-woocommerce' ),
			// Order details box.
			'Invoice'                 => __( 'Invoice', 'webappick-pdf-invoice-for-woocommerce' ),
			'Invoice Number'          => __( 'Invoice Number', 'webappick-pdf-invoice-for-woocommerce' ),
			'Invoice Date'            => __( 'Invoice Date', 'webappick-pdf-invoice-for-woocommerce' ),
			'Credit Note'             => __( 'Credit Note', 'webappick-pdf-invoice-for-woocommerce' ),
			'Credit Note Number'      => __( 'Credit Note Number', 'webappick-pdf-invoice-for-woocommerce' ),
			'Order Number'            => __( 'Order Number', 'webappick-pdf-invoice-for-woocommerce' ),
			'Order Date'              => __( 'Order Date', 'webappick-pdf-invoice-for-woocommerce' ),
			'Order Status'            => __( 'Order Status', 'webappick-pdf-invoice-for-woocommerce' ),
			'Payment Method'          => __( 'Payment Method', 'webappick-pdf-invoice-for-woocommerce' ),
			'Shipping Method'         => __( 'Shipping Method', 'webappick-pdf-invoice-for-woocommerce' ),
			'Delivery Date'           => __( 'Delivery Date', 'webappick-pdf-invoice-for-woocommerce' ),
			'Time Slot'               => __( 'Time Slot', 'webappick-pdf-invoice-for-woocommerce' ),
			// Item table columns.
			'No.'                     => __( 'No.', 'webappick-pdf-invoice-for-woocommerce' ),
			'Item'                    => __( 'Item', 'webappick-pdf-invoice-for-woocommerce' ),
			'ID'                      => __( 'ID', 'webappick-pdf-invoice-for-woocommerce' ),
			'SKU'                     => __( 'SKU', 'webappick-pdf-invoice-for-woocommerce' ),
			'Parent SKU'              => __( 'Parent SKU', 'webappick-pdf-invoice-for-woocommerce' ),
			'GTIN'                    => __( 'GTIN', 'webappick-pdf-invoice-for-woocommerce' ),
			'Category'                => __( 'Category', 'webappick-pdf-invoice-for-woocommerce' ),
			'Description'             => __( 'Description', 'webappick-pdf-invoice-for-woocommerce' ),
			'Weight'                  => __( 'Weight', 'webappick-pdf-invoice-for-woocommerce' ),
			'Dimension'               => __( 'Dimension', 'webappick-pdf-invoice-for-woocommerce' ),
			'Dimensions'              => __( 'Dimensions', 'webappick-pdf-invoice-for-woocommerce' ),
			'Cost'                    => __( 'Cost', 'webappick-pdf-invoice-for-woocommerce' ),
			'Qty'                     => __( 'Qty', 'webappick-pdf-invoice-for-woocommerce' ),
			'Total'                   => __( 'Total', 'webappick-pdf-invoice-for-woocommerce' ),
			'Discount'                => __( 'Discount', 'webappick-pdf-invoice-for-woocommerce' ),
			'Total Discount'          => __( 'Total Discount', 'webappick-pdf-invoice-for-woocommerce' ),
			'Total Inc. Discount'     => __( 'Total Inc. Discount', 'webappick-pdf-invoice-for-woocommerce' ),
			'Total Ex. Discount'      => __( 'Total Ex. Discount', 'webappick-pdf-invoice-for-woocommerce' ),
			'Regular Price'           => __( 'Regular Price', 'webappick-pdf-invoice-for-woocommerce' ),
			'Regular Price with Tax'  => __( 'Regular Price with Tax', 'webappick-pdf-invoice-for-woocommerce' ),
			'Sale Price'              => __( 'Sale Price', 'webappick-pdf-invoice-for-woocommerce' ),
			'Sale Price with Tax'     => __( 'Sale Price with Tax', 'webappick-pdf-invoice-for-woocommerce' ),
			'Price with Tax'          => __( 'Price with Tax', 'webappick-pdf-invoice-for-woocommerce' ),
			'Unit Price'              => __( 'Unit Price', 'webappick-pdf-invoice-for-woocommerce' ),
			'HSN/SAC'                 => __( 'HSN/SAC', 'webappick-pdf-invoice-for-woocommerce' ),
			'Taxable Value'           => __( 'Taxable Value', 'webappick-pdf-invoice-for-woocommerce' ),
			'Duration'                => __( 'Duration', 'webappick-pdf-invoice-for-woocommerce' ),
			'From'                    => __( 'From', 'webappick-pdf-invoice-for-woocommerce' ),
			'To'                      => __( 'To', 'webappick-pdf-invoice-for-woocommerce' ),
			// Totals.
			'Items Subtotal'          => __( 'Items Subtotal', 'webappick-pdf-invoice-for-woocommerce' ),
			'Coupon(s)'               => __( 'Coupon(s)', 'webappick-pdf-invoice-for-woocommerce' ),
			'Fees'                    => __( 'Fees', 'webappick-pdf-invoice-for-woocommerce' ),
			'Tax'                     => __( 'Tax', 'webappick-pdf-invoice-for-woocommerce' ),
			'Order Total'             => __( 'Order Total', 'webappick-pdf-invoice-for-woocommerce' ),
			'Order Total Without Tax' => __( 'Order Total Without Tax', 'webappick-pdf-invoice-for-woocommerce' ),
			'Refund'                  => __( 'Refund', 'webappick-pdf-invoice-for-woocommerce' ),
			'Net Payment'             => __( 'Net Payment', 'webappick-pdf-invoice-for-woocommerce' ),
			'Total Quantity'          => __( 'Total Quantity', 'webappick-pdf-invoice-for-woocommerce' ),
			'Total Weight'            => __( 'Total Weight', 'webappick-pdf-invoice-for-woocommerce' ),
			'Customer Note'           => __( 'Customer Note', 'webappick-pdf-invoice-for-woocommerce' ),
			// Bank accounts (Challan Pro).
			'Bank Name'               => __( 'Bank Name', 'webappick-pdf-invoice-for-woocommerce' ),
			'Account Name'            => __( 'Account Name', 'webappick-pdf-invoice-for-woocommerce' ),
			'Account No'              => __( 'Account No', 'webappick-pdf-invoice-for-woocommerce' ),
			'Sort Code'               => __( 'Sort Code', 'webappick-pdf-invoice-for-woocommerce' ),
			'IBAN'                    => __( 'IBAN', 'webappick-pdf-invoice-for-woocommerce' ),
			'BIC/Swift'               => __( 'BIC/Swift', 'webappick-pdf-invoice-for-woocommerce' ),
		);
	}
}
