<?php
/**
 * Invoice Generator — builds the HTML invoice for a WooCommerce order.
 *
 * @package Marginminds
 */

namespace Marginminds\Gst\Invoice;

use Marginminds\Gst\Checkout\Checkout_Fields;
use Marginminds\Gst\GST\Tax_Manager;
use Marginminds\Gst\Orders\Order_Meta;

defined( 'ABSPATH' ) || exit;

/**
 * Builds and delivers the HTML invoice document.
 *
 * Responsibilities:
 *  - Compute the invoice number from the configured prefix (with date
 *    placeholders such as {year}, {month}, {fy}) + order ID
 *  - Build the secure invoice URL (order key as auth token)
 *  - Render the full invoice HTML via the invoice template
 *
 * The rendered HTML is a self-contained document suitable for browser
 * printing or saving as PDF via the browser's native print dialog.
 */
class Invoice_Generator {

	/**
	 * Merged plugin settings.
	 *
	 * @var array
	 */
	private $settings;

	/**
	 * Order_Meta reader instance.
	 *
	 * @var Order_Meta
	 */
	private $order_meta;

	/**
	 * Checkout_Fields instance for reading the customer GSTIN.
	 *
	 * @var Checkout_Fields
	 */
	private $checkout_fields;

	/**
	 * Tax_Manager instance for state code resolution.
	 *
	 * @var Tax_Manager
	 */
	private $tax_manager;

	/**
	 * Constructor — creates dependencies without registering any hooks.
	 */
	public function __construct() {
		$this->tax_manager     = new Tax_Manager();
		$this->settings        = $this->tax_manager->get_settings();
		$this->order_meta      = new Order_Meta();
		$this->checkout_fields = new Checkout_Fields();
	}

	/**
	 * Return the invoice number for an order.
	 *
	 * Format: {prefix}{order_id}, e.g. "INV-1234".
	 *
	 * The prefix may contain date placeholders, resolved from the order's
	 * creation date (so the number never changes after the order is placed):
	 *   {year}  4-digit year        e.g. 2026
	 *   {yy}    2-digit year        e.g. 26
	 *   {month} 2-digit month       e.g. 04
	 *   {day}   2-digit day         e.g. 09
	 *   {fy}    Indian financial year (April–March) e.g. 2026-27
	 *
	 * Example: "INV/{fy}/" gives "INV/2026-27/1234".
	 *
	 * @param \WC_Order $order WooCommerce order.
	 * @return string
	 */
	public function get_invoice_number( \WC_Order $order ): string {
		$prefix = '' !== $this->settings['invoice_prefix'] ? $this->settings['invoice_prefix'] : 'INV-';
		$number = self::replace_prefix_placeholders( $prefix, $order->get_date_created() ) . $order->get_id();

		/**
		 * Filters the invoice number for an order.
		 *
		 * @param string    $number Invoice number.
		 * @param \WC_Order $order  WooCommerce order.
		 */
		return (string) apply_filters( 'marginminds_gst_invoice_number', $number, $order );
	}

	/**
	 * Replace {year}, {yy}, {month}, {day} and {fy} in an invoice prefix.
	 *
	 * Placeholders are case-insensitive. Unknown placeholders are left as-is.
	 *
	 * @param string                  $prefix Raw prefix from settings.
	 * @param \DateTimeInterface|null $date   Order creation date; falls back to now.
	 * @return string
	 */
	public static function replace_prefix_placeholders( string $prefix, $date = null ): string {
		if ( false === strpos( $prefix, '{' ) ) {
			return $prefix;
		}

		if ( ! $date instanceof \DateTimeInterface ) {
			$date = new \DateTimeImmutable( 'now', wp_timezone() );
		}

		$year     = (int) $date->format( 'Y' );
		$fy_start = (int) $date->format( 'n' ) >= 4 ? $year : $year - 1;

		return str_ireplace(
			array( '{year}', '{yy}', '{month}', '{day}', '{fy}' ),
			array(
				$date->format( 'Y' ),
				$date->format( 'y' ),
				$date->format( 'm' ),
				$date->format( 'd' ),
				$fy_start . '-' . substr( (string) ( $fy_start + 1 ), -2 ),
			),
			$prefix
		);
	}

	/**
	 * Return the secure URL for viewing/downloading the invoice.
	 *
	 * The order key acts as the auth token so no login is required for
	 * guest customers who follow the link from their confirmation email.
	 *
	 * @param \WC_Order $order WooCommerce order.
	 * @return string
	 */
	public function get_invoice_url( \WC_Order $order ): string {
		return add_query_arg(
			array(
				'gstmarginminds_invoice' => $order->get_id(),
				'key'               => $order->get_order_key(),
			),
			home_url( '/' )
		);
	}

	/**
	 * Return the secure URL that triggers a file download of the invoice.
	 *
	 * Identical to get_invoice_url() but adds download=1 so the server
	 * sends Content-Disposition: attachment.
	 *
	 * @param \WC_Order $order WooCommerce order.
	 * @return string
	 */
	public function get_download_url( \WC_Order $order ): string {
		return add_query_arg(
			array(
				'gstmarginminds_invoice' => $order->get_id(),
				'key'               => $order->get_order_key(),
				'download'          => '1',
			),
			home_url( '/' )
		);
	}

	/**
	 * Render the full invoice HTML document for an order.
	 *
	 * Uses output buffering so the template can use plain PHP/HTML without
	 * returning a string.
	 *
	 * @param \WC_Order $order WooCommerce order.
	 * @return string Complete HTML document.
	 */
	public function render( \WC_Order $order ): string {
		// Register the invoice stylesheet so the template can output it via
		// wp_styles()->do_items() without going through wp_head().
		wp_register_style(
			'gst-mm-invoice',
			MMSGST_URL . 'views/invoice/invoice.css',
			array(),
			MMSGST_VERSION
		);
		wp_enqueue_style( 'gst-mm-invoice' );

		// Variables made available inside the template.
		$settings            = $this->settings;
		$breakdown           = $this->order_meta->get_breakdown( $order );
		$customer_gstin      = $this->checkout_fields->get_order_gstin( $order );
		$invoice_number      = $this->get_invoice_number( $order );
		$business_state_name = $this->tax_manager->state_name_from_code( $settings['business_state'] );

		ob_start();
		include MMSGST_DIR . 'views/invoice/invoice-template.php';
		return (string) ob_get_clean();
	}
}
