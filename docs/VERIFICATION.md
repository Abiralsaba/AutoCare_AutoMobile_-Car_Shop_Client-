# Verification and performance

Verified on 29 November 2026 in the local macOS workspace.

## Runtime and checks

| Check | Result |
| --- | --- |
| Runtime | PHP 8.4.28, Laravel 13.44.1, Filament 5.12.0, Composer 2.11.3, Node 24.19.0 |
| Frontend | React 19.3.1, Vite 8.4.0, Tailwind CSS 4.3.5, TypeScript 6.0.3 |
| Database | XAMPP MariaDB 10.4.28 at 127.0.0.1:3307, separate application and test accounts |
| PHPUnit | 10 tests passed, 241 assertions against isolated MariaDB fixtures |
| Playwright | 16 tests passed. The two desktop-only checks were skipped in the mobile project. |
| Production build | Passed. Base JavaScript 2.42 KB gzip, optional storefront and React 71.99 KB gzip, shared CSS 9.25 KB gzip. Motion comparison and optional marketing load on demand. |
| Dependency review | Composer audit and npm audit reported zero known advisories. |
| Application content | Zero products, brands, vehicle makes, fitments, bookings, quotations, and orders. Four services and eleven shopping categories populated. |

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

All eleven category cards have photographs. Their pages returned HTTP 200 from the desktop and mobile browsers, and the category directory rendered all eleven photos. Playwright covered automatic right-to-left progression, pause, manual arrow scrolling, the expanded grid and reduced motion. The homepage adds 2.61 KB gzip of route CSS and 1.33 KB gzip for the category rail. The smaller hero asset is 36.5 KB. The audit loaded the main module and the category rail, with the search suggestion module loading on interaction in the empty-catalogue state.

## Screenshots

- [Homepage, desktop at 1440 px](screenshots/home-desktop.webp)
- [Homepage, mobile at 390 px](screenshots/home-mobile.webp)
- [Workshop, desktop at 1440 px](screenshots/workshop-desktop.webp)
- [Workshop, mobile at 390 px](screenshots/workshop-mobile.webp)
- [Workshop vehicle breakdown](screenshots/workshop-breakdown.webp)
- [All categories expanded, desktop](screenshots/categories-expanded-desktop.webp)
- [All categories expanded, mobile](screenshots/categories-expanded-mobile.webp)
