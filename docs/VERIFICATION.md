# Verification and performance

Verified on 29 November 2026 in the local macOS workspace.

## Runtime and checks

| Check | Result |
| --- | --- |
| Runtime | PHP 8.4.28, Laravel 13.44.1, Filament 5.12.0, Composer 2.11.3, Node 24.19.0 |
| Frontend | React 19.3.1, Vite 8.4.0, Tailwind CSS 4.3.5, TypeScript 6.0.3 |
| Database | XAMPP MariaDB 10.4.28 at 127.0.0.1:3307, separate application and test accounts |
| PHPUnit | 11 tests passed, 253 assertions against isolated MariaDB fixtures |
| Playwright | 16 tests passed. The two desktop-only checks were skipped in the mobile project. |
| Production build | Passed. Base JavaScript 2.37 KB gzip, route storefront CSS 3.16 KB gzip, and shared CSS 9.33 KB gzip. Motion comparison and optional marketing load on demand. |
| Dependency review | Composer audit and npm audit reported zero known advisories. |
| Application content | Baseline seeder remains catalogue-empty. The main local database has two opt-in, clearly labeled sample products for visual review. Four services and eleven shopping categories are populated. |

The browser suite checked navigation, URL state and filters, appointment and quotation requests, registration, cash-on-delivery checkout, order history, and guest access to the staff panel. The last-stock test used multiple PHP workers and two independent browser sessions. One received HTTP 201, the other received HTTP 422, and inventory finished at zero. The responsive sweep checked 360, 390, 768, 1024, 1440 and 1920 px for overflow, JavaScript errors, failed requests and reduced motion.

Representative MariaDB `EXPLAIN` checks selected `products_brand_id_published_at_index`, `product_part_normalized_index` and `vehicle_fitment_status`. These are empty-catalogue plans. Recheck them against representative imported records.

## Lighthouse

Lighthouse 13.6.0 ran with headless Chrome 158, a cold browser profile, precompiled assets and a loopback gzip proxy. Indexing was enabled solely on that loopback audit instance to exercise the production metadata configuration. The storefront on port 8080 served with indexing disabled.

| Page and preset | Performance | Accessibility | SEO | LCP | CLS | TBT |
| --- | --- | --- | --- | --- | --- | --- |
| Refreshed homepage, mobile | 99 | 100 | 100 | 2.04 s | 0.0010 | 0 ms |
| Redesigned workshop, mobile | 98 | 100 | 100 | 2.34 s | 0.0008 | 0 ms |
| Earlier homepage, desktop | 100 | 100 | 100 | 0.52 s | 0.0019 | 0 ms |

Mobile used simulated 150 ms RTT, 1,638 kbps downstream and 4× CPU slowdown. Desktop used simulated 40 ms RTT and 10,240 kbps, with no CPU slowdown. An earlier direct PHP preview audit without text compression measured a 3.53 s mobile homepage LCP and 91 performance before the last stylesheet reduction. The regular local preview intentionally blocks indexing. Real network performance and field INP require production traffic. Keep gzip or equivalent text compression enabled when hosting.

## Workshop redesign checks

The workshop stylesheet is 4.32 KB gzip and its motion module is 0.93 KB gzip. The mobile hero is 30.7 KB and the lazy-loaded car illustration is 60.1 KB. Playwright checked the dark theme, keyboard and touch selection, panel focus and reduced motion. The browser smoke check verified the landing page, booking, quotes, services, service details and projects on desktop and mobile. The disclosure panels also worked with JavaScript disabled.

## Storefront redesign checks

All eleven category cards use original, optimized 720 px studio packshots. Their pages returned HTTP 200 from desktop and mobile browsers, and the directory rendered all eleven images in an all-expanded grid. The responsive layout uses six columns at wide desktop, four and three columns at intermediate widths, and two columns on phones. A live browser geometry check measured zero overlap between each featured product image region and its information region at 1440 px and 390 px. The same sweep found no broken images, JavaScript errors, failed requests or horizontal overflow. The smaller hero asset remains 36.5 KB.

## Screenshots

- [Homepage, desktop at 1440 px](screenshots/home-desktop.webp)
- [Homepage, mobile at 390 px](screenshots/home-mobile.webp)
- [Workshop, desktop at 1440 px](screenshots/workshop-desktop.webp)
- [Workshop, mobile at 390 px](screenshots/workshop-mobile.webp)
- [Workshop vehicle breakdown](screenshots/workshop-breakdown.webp)
- [All categories expanded, desktop](screenshots/categories-expanded-desktop.webp)
- [All categories expanded, mobile](screenshots/categories-expanded-mobile.webp)
- [Professional category grid, desktop](screenshots/categories-professional-desktop.webp)
- [Professional category grid, mobile](screenshots/categories-professional-mobile.webp)
- [Professional featured products, desktop](screenshots/products-professional-desktop.webp)
- [Professional featured products, mobile](screenshots/products-professional-mobile.webp)
