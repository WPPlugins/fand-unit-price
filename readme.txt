=== Fand Unit Price ===
Contributors: fandevelop
Tags: woocommerce, unit price, base price, price per kg, price per litre
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show the unit price (per kg, litre, metre or square metre) on WooCommerce product pages, calculated from the net quantity. Compatible with WCFM.

== Description ==

Fand Unit Price displays the unit price of your products (price per kilogram, litre, metre or square metre) on the product page. Enter the net quantity of the product once, and the price is calculated from the current price every time the page is displayed, so a price change or a sale never leaves a stale value.

Useful for food, pet food, drinks, bulk products, fabrics, flooring and any product sold in a given quantity.

**Features**

* Net quantity and unit (g, kg, ml, cl, l, cm, m, m²) on simple products and on each variation. A variation without its own quantity uses the values of the parent product.
* Unit price per kg, litre, metre or square metre. For weights and volumes you can choose a reference of 100 g or 100 ml instead.
* Calculated from the active price (sales included) and your WooCommerce tax display settings.
* Variable products show "From" the lowest unit price when every variation has a net quantity, and the unit price of the selected variation when a variation is chosen.
* Editable display format, for example `{price} / {unit}` or `({price} per {unit})`.
* Nothing is shown when no net quantity is set, or when the net quantity is exactly equal to the reference unit (for example 1 kg), because the unit price would be identical to the total price.
* Compatible with WCFM Frontend Manager: net quantity and unit fields in the vendor product editor (Shipping tab and variations).
* Compatible with classic and block themes. The plugin adds no CSS: your theme styles the output.
* Compatible with WooCommerce High-Performance Order Storage (HPOS).


The unit price is shown on the single product page. Product lists, cart and checkout are not covered in this version.

The plugin makes no external requests and does not change prices, orders or stock.

Which products must show a unit price depends on your country's rules. This plugin calculates and displays the unit price you configure; it does not decide whether a product is concerned.

**For developers**

The output can be changed with the `fandup_unit_price_html` filter. The element uses the `fandup-unit-price` CSS class.

== Installation ==

1. Make sure WooCommerce is installed and active.
2. Upload the `fand-unit-price` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen.
3. Activate the plugin.
4. Edit a product, open the Shipping tab, and fill in the Net quantity (for example 250) and its unit (for example g). For variations, open the variation and fill the same fields, or leave them empty to use the parent values.
5. Optional: go to WooCommerce > Settings > Products to choose the reference units and the display format.

== Frequently Asked Questions ==

= The unit price does not appear. =

Check that the product has a net quantity and a unit, that the net quantity is not exactly equal to the reference unit (for example 1 kg), and that the product has a price. For a variable product, every visible variation needs a net quantity (its own or the parent's) to show the "From" price. Then clear your cache.

= Is the unit price updated during a sale? =

Yes. It is calculated from the active price each time the page is displayed.

= Does it include tax? =

It follows your WooCommerce tax display settings for product pages.

= Does it use the shipping weight? =

No. The shipping weight often includes the packaging. The unit price is based on the net quantity you enter.

= Does it work with WCFM? =

Yes. The Net quantity and unit fields are added to the Shipping tab of the WCFM product editor and to each variation. A variation left empty uses the values of the parent product.

= Can I show the unit price in shop pages, the cart and the checkout? =

Not in this version.

= What happens on uninstall? =

The plugin settings are deleted. Net quantities saved on products are kept.

= Does this make my shop compliant with unit price regulations? =

The plugin helps you display a unit price, but you remain responsible for complying with the rules that apply to your products and country. Check the regulations or ask the competent authority if in doubt.

== Screenshots ==

1. Unit price displayed under the add to cart form on a product page.
2. Net quantity and unit fields in the product Shipping tab.
3. Net quantity and unit on a variation.
4. Reference units and display format in WooCommerce > Settings > Products.
5. Net quantity and unit fields in the WCFM product editor, on the product and on each variation.

== Changelog ==

= 1.0.0 =
* First public release.

== Upgrade Notice ==

= 1.0.0 =
First public release.
