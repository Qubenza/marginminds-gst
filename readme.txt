=== MarginMinds – GST & Tax Invoice for WooCommerce ===
Contributors: qubenza
Tags: gst, woocommerce gst, tax invoice, gst invoice, india gst
Requires at least: 6.4
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.1.0
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate GST-compliant tax invoices, CGST/SGST/IGST breakdowns, and advanced tax summaries for WooCommerce stores.

== Description ==

MarginMinds GST helps Indian WooCommerce store owners handle GST effortlessly.

Configure your business GSTIN, apply CGST/SGST or IGST, collect customer GSTIN at checkout, and generate GST-compliant PDF invoices — all from a single, easy-to-use settings panel.

== Source Code ==
The full source code is available at: https://github.com/Qubenza/marginminds-gst

**Free Features:**

* Configure business GSTIN and legal name
* Enable CGST/SGST or IGST tax types
* Set default GST rate (0%, 5%, 12%, 18%, 28%)
* Inclusive and exclusive tax pricing
* Apply GST based on customer shipping state
* GSTIN field at WooCommerce checkout (optional / required)
* Save customer GSTIN to orders
* Display GST breakdown on cart, checkout, and order summary
* GST details in order confirmation emails
* PDF invoice generation with invoice prefix
* GSTIN printed on invoice
* Attach invoice PDF to order emails
* Dashboard overview

**Coming in Pro:**

* Advanced GST Reports (GSTR-1, GSTR-3B ready)
* HSN / SAC Code Support per product
* Export to CSV / Excel
* B2B and B2C GST Handling
* Priority Support

== Installation ==

1. Upload the `marginminds-gst-invoice` folder to the `/wp-content/plugins/` directory, or install directly through the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Ensure WooCommerce is installed and active.
4. Go to **MarginMinds-gst > Settings** to configure your business GST details.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

Yes. WooCommerce must be installed and active for this plugin to work.

= Is this plugin free? =

The core plugin is free. A Pro version with advanced reporting and HSN/SAC support is coming soon.

= Which countries does this plugin support? =

MarginMinds GST plugin is designed specifically for India GST compliance.

= What is a GSTIN? =

GSTIN (Goods and Services Tax Identification Number) is the unique 15-character identifier assigned to every GST-registered business in India.

= Can I add the year or month to the invoice number? =

Yes. In Settings → Invoice Prefix you can use these placeholders, which are filled in from the order date:

* `{year}` – 4-digit year (2026)
* `{yy}` – 2-digit year (26)
* `{month}` – 2-digit month (04)
* `{day}` – 2-digit day (09)
* `{fy}` – Indian financial year, April to March (2026-27)

For example, `INV-{year}{month}-` gives `INV-202604-1001`, and `INV/{fy}/` gives `INV/2026-27/1001`. Developers can change the full number with the `marginminds_gst_invoice_number` filter.

= Where can I report bugs or request features? =

Please open an issue on our support forum. We aim to respond within 48 hours.

== Screenshots ==

1. Settings page — Tax configuration.
2. Settings page — WooCommerce integration.
3. Dashboard — overview of your settings.
4. Checkout — GSTIN field shown to customers.
5. Cart page showing CGST/SGST breakdown.
6. Checkout page with GST in order summary.
7. Order received page with GST details and invoice download.
8. Admin GST invoices list with View and Download options.
9. GST-compliant tax invoice.


== Changelog ==

= 1.1.0 =
* Added {year}, {yy}, {month}, {day} and {fy} (financial year) placeholders to the invoice prefix, e.g. INV/{fy}/ gives INV/2026-27/1001.
* Added marginminds_gst_invoice_number filter.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.1.0 =
Invoice prefix now supports date placeholders like {year}, {month} and {fy}.

= 1.0.0 =
Initial release of MarginMinds.
