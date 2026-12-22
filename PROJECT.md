# SizeMatch: separate project definition

Separate from FitRisk. FitRisk is a B2B review tool for product teams; SizeMatch is a
shopper-facing size-chart helper for a store's own website.

## What it does
Compares numbers a shopper types (height, weight, chest, waist, hip) with the size chart the
store itself enters, and shows which size range they fall in, with the reason per measurement.

## Rules for this project
- Uses only the store's own size chart. No third-party body datasets.
- Runs in the browser. Shopper numbers are never sent, stored, or tracked (v0.1).
- Results are worded as "your numbers fall within size X on our chart", never "this will fit".
- Height and weight alone are labelled as the weaker basis; body measurements count first.
- Overlaps show both sizes; out-of-chart says so instead of guessing.
- No accuracy or return-reduction claims unless measured with consented data and a documented evaluation.

## Phases
1. v0.1 (this): chart-based helper, shortcode, WooCommerce tab, English, Persian and French. Tested end to end on WordPress 7.2 + WooCommerce.
2. Per-product fit notes: store adds "runs small / relaxed fit" text shown beside the result (no automatic size shift).
3. Optional, opt-in feedback: after delivery, ask "did the size fit?" only with explicit consent and a privacy notice; stored aggregated per product.
4. Evaluation: with consented feedback, measure how often the suggested range matched kept sizes, with sample sizes and intervals.
5. Only after phase 4: consider adjusting suggestions per product from evidence, documented and reviewable by the store.

## Tests
See TESTING.md.
