# SizeMatch Chart Helper (WordPress plugin)

**Created by Dina Torabi** — website: [dinacloset.com](https://dinacloset.com) · GitHub: [@Dinameat](https://github.com/Dinameat)

> **Attribution:** SizeMatch Chart Helper was designed and built by Dina Torabi for [dinacloset.com](https://dinacloset.com). If you reuse or adapt it, please keep this credit, the site name dinacloset.com and a link back to [@Dinameat/sizematch](https://github.com/Dinameat/sizematch). Released under the GNU GPL v2.0 or later (see LICENSE).

Shoppers type their height, weight and, if they know them, chest, waist and hip. SizeMatch
compares those numbers with **the store's own size chart** and shows which size range they fall
in, with the reason for each measurement.

- Languages: English, Persian (right-to-left), French
- Shortcode `[sizematch chart="your-chart"]`, or a "Find your size" tab on WooCommerce products
- Runs in the shopper's browser: nothing they type is sent, stored or put in a cookie
- Body measurements count first; height-and-weight-only results are labelled as the weaker basis
- Overlapping sizes show both; numbers outside the chart say so instead of guessing

It does not predict fit and makes no claim about returns. It is only as good as the chart you enter.

## Install
Download `dist/sizematch-0.1.2.zip` (or zip the `sizematch/` folder), then in WordPress:
Plugins > Add New > Upload Plugin. Requires WordPress 6.0+ and PHP 7.4+.

## Set up
1. Settings > SizeMatch: name a chart and paste CSV:
   ```
   size,height_min,height_max,weight_min,weight_max,chest_min,chest_max,waist_min,waist_max,hip_min,hip_max
   S,155,165,45,57,82,88,66,72,,
   ```
   Any range column is optional. Height, chest, waist, hip in cm; weight in kg.
2. Add the shortcode to a page, or choose the chart on a WooCommerce product (General tab).

## Development
- `node --test tests/*.test.js` for the comparison logic
- `python3 tools/build_mo.py` after changing any text (rebuilds .pot and .mo, fails on missing translations)
- See `TESTING.md` and `PROJECT.md` (scope and phases)

Separate from FitRisk, which is a B2B review tool for product teams.

## Author & License

Created by **Dina Torabi** for **[dinacloset.com](https://dinacloset.com)** (GitHub: [@Dinameat](https://github.com/Dinameat)). Licensed under the [GNU General Public License v2.0 or later](LICENSE) (GPL-2.0-or-later). You may use, modify and share it, but any copy or modified version must keep the copyright notice, the credit to Dina Torabi and the site name dinacloset.com, and anything you distribute based on it must stay under the same GPL license with its source code available.
