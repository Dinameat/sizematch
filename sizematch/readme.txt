=== SizeMatch Chart Helper ===
Contributors: dinatorabi
Tags: size chart, size guide, woocommerce, fit
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.2
License: GPLv2 or later

Shoppers compare their own height, weight and body measurements with YOUR size chart and see which size range their numbers fall in, and why.

== Description ==

* You enter your own size chart (per product type) under Settings > SizeMatch.
* Shoppers type what they know: height, weight, chest, waist, hip.
* The plugin shows the size whose ranges contain their numbers, both sizes when ranges overlap, the closest size when nothing fits exactly, or "outside our chart".
* Every result lists each measurement: inside the range, or how many cm/kg above or below.
* Body measurements count before height and weight. A height/weight-only result is labelled as the weaker basis.

Privacy: the comparison runs in the shopper's browser. Nothing they type is sent to your server, stored, or put in a cookie.

What it is not: it does not predict fit, does not learn from shoppers, and makes no claim about returns. It is only as good as the size chart you enter.

== Usage ==

1. Settings > SizeMatch: name a chart and paste CSV, for example:
   size,height_min,height_max,weight_min,weight_max,chest_min,chest_max,waist_min,waist_max
   S,155,165,45,57,82,88,66,72
2. Put [sizematch chart="your-chart-slug"] on any page, or
3. With WooCommerce: pick the chart on the product (General tab). A "Find your size" tab appears.

English, Persian (fa_IR) and French (fr_FR) included.

== Credit ==

Made by dinacloset.com. A small "Size helper by dinacloset.com" link shows under the helper; the store owner can turn it off in Settings > SizeMatch.

== Changelog ==

= 0.1.2 =
* Fix: chart picker now has its own SizeMatch tab in Product data, so it shows for variable products too.
* Fix: saving a product without the picker no longer clears its chart.

= 0.1.1 =
* Credit to dinacloset.com in plugin details and under the helper (can be turned off).

= 0.1.0 =
* First version.
