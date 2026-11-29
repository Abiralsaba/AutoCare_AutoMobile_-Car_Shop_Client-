# Auto Care development plan and checklist

Updated 29 November 2026. Check a stage after its features and verification are complete. Catalogue records belong in isolated tests until real inventory is supplied.

| Stage | Deliverable | Status |
| --- | --- | --- |
| 0 | Workspace, reference, runtime and database audit | Complete |
| 1 | Laravel, React, Tailwind, MariaDB and schema | Verified with live migrations and isolated test connection |
| 2 | Crimson design system and responsive site navigation | Verified at desktop, tablet and mobile widths |
| 3 | Homepage, public pages and catalogue layouts | Verified by route smoke tests and HTTP assertions |
| 4 | Shared search, filter facets and verified vehicle fitment | Verified with isolated catalogue fixtures |
| 5 | Workshop, booking, quotation, private attachments and admin workflows | Verified by booking, file authorization and Filament action tests |
| 6 | Accounts, wishlist, cart, checkout, tracking and Filament | Verified by account, commerce and staff access tests |
| 7 | SEO, tracking readiness, security, tests and performance | Verified by production build, dependency review and Lighthouse audits |
| 8 | Browser review, screenshot evidence and handover | Verified locally |

## Decisions

- Use Japan Parts for commerce hierarchy and create an original red, graphite and white interface.
- The XAMPP PHP build reports 8.2.4 and lacks intl. Use a supported separate PHP binary for Laravel 13 and Filament where installation succeeds.
- XAMPP Apache and the configured database socket were unreachable at audit time. Try its bundled MariaDB with a workspace-only data directory and loopback port, leaving the installed data directory untouched.
- The original Auto Care logo and business photography have yet to be supplied. Use a plain brand text label and identified illustrative development imagery.
- Preserve an empty baseline product, inventory, manufacturer and fitment dataset. Seed approved workshop service categories and navigation category names. Keep the two visual-review products in the opt-in `DemoCatalogSeeder` only.


## Acceptance checklist

- [x] Audit the workspace, reference layouts, PHP requirements and XAMPP binaries.
- [x] Run migrations on the dedicated MariaDB instance and separate test schema.
- [x] Build the crimson storefront, keyboard navigation, motion and mobile layouts.
- [x] Verify empty states, published product lookup, filter combinations and vehicle fitment.
- [x] Verify bookings, quotations, private attachment access and staff status changes.
- [x] Verify accounts, cart merge, cash-on-delivery checkout, stock concurrency and order tracking.
- [x] Verify SEO templates, production build, dependency audits and representative performance.
- [x] Capture desktop and mobile screenshots and document startup and handover.

## Future launch work

- [ ] Supply the official logo, facility and project photography, and approved policy copy.
- [ ] Onboard real products, prices, inventory, brands and verified fitment.
- [ ] Confirm delivery terms and connect approved SMTP, analytics or payment services as needed.
- [ ] Deploy on the approved host, then verify mail, HTTPS, performance and crawling there.

## Workshop visual refresh

- [x] Review the current workshop routes, shared header, homepage teaser, and booking paths.
- [x] Apply the black and red theme across the workshop area and redesign the landing page.
- [x] Add layered motion, original imagery and a keyboard-operable vehicle breakdown.
- [x] Verify the workshop at desktop and mobile widths and refresh screenshots.

Verification recorded in [the QA report](VERIFICATION.md).

## Storefront visual refresh

- [x] Review the homepage screenshots, shared navigation, catalogue routes, and current empty inventory state.
- [x] Redesign the storefront header, hero, and full landing page.
- [x] Add credited category imagery and an expanded grid.
- [x] Verify desktop, mobile, reduced motion, and all category links. Refresh screenshots and QA notes.

Verification recorded in [the QA report](VERIFICATION.md).

## Professional catalogue revision

- [x] Keep the current shared header unchanged.
- [x] Replace mixed category photography with eleven consistent studio packshots.
- [x] Rebuild the category directory as an aligned six-column desktop grid and two-column mobile grid.
- [x] Rebuild featured products with isolated image and content regions so media cannot overlap text.
- [x] Refresh the two opt-in sample listings with professional names and matching product imagery.
- [x] Verify image loading, responsive alignment, horizontal overflow, product-card geometry and automated checks.
- [x] Capture refreshed desktop and mobile category and product evidence.
