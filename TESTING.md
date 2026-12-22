# Testing

## Automatic (CI, every push and PR)
- PHP syntax on PHP 7.4 (the minimum).
- `node --test tests/*.test.js`: comparison logic on a fictional chart (7 cases).
- `python3 tools/build_mo.py`: every source string is translated in fa_IR and fr_FR, and the .mo files are up to date.

## End to end (run locally, last run 2026-12-22)
Environment: WordPress 7.2 on SQLite, PHP 8.4, WooCommerce (latest), headless Chromium.

`tests/e2e.py` (shopper form, in en_US, fa_IR, fr_FR):
- empty form, height/weight only, overlapping sizes, body measurements vs disagreeing height/weight, closest size, outside the chart: all gave the expected result in all three languages
- Persian page renders right-to-left
- no network request is made while the shopper sizes (privacy check)
- no JavaScript errors

`tests/e2e_admin.py` (store owner):
- add a chart through Settings > SizeMatch; invalid rows produce warnings, not silent fixes
- pick the chart on a WooCommerce product; the "Find your size" tab appears and works

Uninstall removes the plugin's options and product meta.

Screenshots: `test-results/`.

Bug found and fixed during testing: a new chart added from the empty "Add a chart" box was dropped on save.

To reproduce: install WordPress with the SQLite plugin, copy `sizematch/` into `wp-content/plugins/`, activate, create a page with `[sizematch chart="tops"]`, then run
`python tests/e2e.py http://localhost:8099 <page_id>` and `python tests/e2e_admin.py http://localhost:8099`.
