# Sync Code Hotel — UI polish checklist

Visual system for the live demo at hotel.synccode.co.zw. Colours and type live in `public/hms-tokens.css` (charcoal + Sync Code crimson). Do not introduce a second palette.

## Rules

1. **One primary CTA** per view (forest green). Secondary = outline. Danger = outline/text only.
2. **Buttons:** guest pages use `.hms-btn` (`.hms-btn--secondary`, `--ghost`, `--danger`). Legacy `.default-btn` still maps to the same look.
3. **Admin page chrome:** `@include('admin.partials.page_header', ['title' => '…', 'lead' => '…', 'actions' => '…'])` — no Rocker `page-breadcrumb` / `javascript:;` crumbs.
4. **Tables:** `table.hms-table` inside a card; DataTables empty copy already set in the admin layout.
5. **Forms:** label → field → hint/error. Sticky save on long forms via `.hms-form-actions`.
6. **Empty states:** logo or icon + one sentence + one next step.
7. **Copy:** sentence case titles (“All bookings”), fix typos, no `javaScript:;` links.
8. **Mobile:** 44px targets; booking tables become cards under 768px where `.hms-booking-cards` is used.

## Per-page done when

- Desktop and mobile look intentional
- Empty / error states exist
- Buttons and tokens match this doc
- No leftover coloured `border-start border-3` Rocker widgets
- Smoke-checked after deploy
