# Customer panel — new design (v2) assets

Source: the new customer design mockups (`C:\Users\hkbcs\Downloads\printadors`), copied unchanged on 2026-12-18.
Kept separate from `assets/customernew/` (the current live panel) so both designs can coexist while pages are migrated.

## Load order

Every page: `css/styles.css` → `css/dashboard.css` → page CSS → `css/customer-theme.css` (always last).
Fonts: Google Fonts — Bricolage Grotesque, Figtree, Inter.

| Page            | CSS (between dashboard.css and customer-theme.css) | JS                                                                 |
|-----------------|-----------------------------------------------------|--------------------------------------------------------------------|
| Dashboard       | —                                                   | profile-menu, dashboard                                            |
| Start a project | new-project, lightbox                               | lightbox, new-project, profile-menu                                |
| Orders          | new-project, orders                                 | final-file-requests, orders, profile-menu                          |
| Final file reqs | new-project, orders                                 | final-file-requests, final-file-requests-page, profile-menu        |
| View project    | new-project, view-project, lightbox                 | lightbox, designer-data, final-file-requests, view-project, profile-menu |
| Invoices        | new-project, orders, billing                        | billing-data, data-table, nav, invoices, profile-menu              |
| Invoice         | new-project, billing                                | billing-data, profile-menu, nav, invoice                           |
| Payments        | new-project, orders, billing                        | billing-data, data-table, nav, payments, profile-menu              |
| Subscription    | new-project, billing                                | nav, subscription, profile-menu                                    |
| Profile         | new-project, billing                                | profile-menu, nav, profile                                         |
| Create product  | create-product                                      | create-product, profile-menu                                       |

## Important

The JS here is the mockup's demo logic: sample data (`billing-data.js`, `designer-data.js`, the arrays in
`dashboard.js` / `orders.js`) and browser storage (localStorage / IndexedDB). It is **not** connected to the
CodeIgniter controllers, database, Stripe or existing AJAX endpoints. When a page is migrated, its data must come
from `Customer.php` / the `api/customer/*` endpoints instead of these sample arrays.
