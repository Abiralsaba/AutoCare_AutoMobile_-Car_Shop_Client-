# Auto Care project notes

## Scope and product decisions

Autocare Automobile Workshop operates in Baridhara, Dhaka. Confirmed contact numbers are 01711153251 and 01796762323. The four initial service categories are repair, customization, detailing and car wash. Parts categories organize navigation. Real products, manufacturer entries, inventory and verified compatibility must come from the owner during catalogue onboarding.

Crimson replaced the gold in the pasted briefs. The storefront uses Japan Parts as the primary navigation reference and keeps the workshop available from the header, hero and footer. Blade serves SEO content and forms. React enhances live search, vehicle controls, before-and-after media and consent. Read [the design system](DESIGN_SYSTEM.md) for media provenance and [the stage checklist](PLAN.md) for evidence.

The workshop routes use a dedicated black-and-red stylesheet. The landing page adds staged reveals, an illustrated vehicle breakdown with native disclosure panels, and pointer-aware motion. The home page also uses a dark workshop teaser.

The refreshed storefront keeps the shared header unchanged and uses a static, all-expanded catalogue grid. Eleven original studio packshots share one light-gray product background, crop and scale system. Two clearly labeled sample products are available through the opt-in `DemoCatalogSeeder`; they are visual-review records, not approved inventory. Image provenance is in `config/storefront.php` and is rendered on the public Photo Credits page.

## Source map

| Location | Responsibility |
| --- | --- |
| `app/Domain` | Catalogue query builder, fitment, form request keys, cart, checkout, payment adapter, status transitions, and audit writes |
| `app/Http/Controllers` | Public storefront, session-backed JSON endpoints, workshop, contact, authentication, and account flows |
| `app/Filament` | Admin panel resources, list pages and live operational statistics |
| `config/administration.php` | Field and navigation definitions for the related Filament resources |
| `resources/views` | Server-rendered storefront, admin attachment links, and error states |
| `resources/js` | React search, cascading vehicle choices, comparison, consent, and progressive enhancements |
| `resources/css/app.css` | Design tokens, Tailwind sources, and responsive styles |
| `resources/css/storefront.css` | Homepage and category photography layouts |
| `resources/css/workshop.css` | Dark workshop theme, responsive layouts and animation |
| `database/migrations` | Portable MySQL/MariaDB schema |
| `database/seeders` | Initial navigation/services plus a separate opt-in visual-review catalogue seeder |
| `tests` | Isolated feature and browser coverage |
| `scripts` | Local database provisioning, application start, and browser QA |

## Invariants

- Application and test databases have separate credentials. Never use migrations that reset the application database to prepare tests.
- Every storefront listing starts from publication rules, and all catalogue channels share the same filter service. Fitment must be backed by a documented record or explicitly documented universal fit.
- All money persists as integer poisha. Checkout calculates prices server-side and uses a signed quote and form key plus cart and stock locks. Historical order items keep their original name, SKU, and unit price.
- Appointments start pending and use Asia/Dhaka. Staff control subsequent states. The quotation photos live on the private disk and require staff authorization to download.
- Administration uses `admin`, `workshop`, and `customer` roles. Staff are created by an interactive command. Operational changes are recorded in the audit log.
- Local indexing, tracking and catalogue feeds start disabled. The checkout uses configurable cash on delivery. Provider credentials and customer-facing policy text require business approval.
