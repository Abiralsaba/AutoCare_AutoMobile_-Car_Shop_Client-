# Production setup and catalogue onboarding

## Business content before launch

- Provide the original Auto Care logo so the same artwork can be used in the header and footer. Set `AUTOCARE_LOGO` to its public optimized copy and retain the untouched source.
- Supply approved workshop, facility, and project photographs, plus alt descriptions and any before/after pairs. Replace the development illustrations.
- Supply the approved privacy, terms, return, and shipping text in Filament’s business settings. Confirm public business hours, email, shipping fee, cash-on-delivery eligibility, and delivery coverage before accepting orders.
- Configure a real SMTP transport if customer reset links or staff enquiry notices should send by email. Set a verified sender and the staff recipient. Provision the provider before enabling SMS.
- Configure validated Meta Pixel, Google Analytics and Search Console values if needed. Tracking starts off and asks visitors for consent when enabled. Events use operation success and internal identifiers, with no contact or free-form search text.

## Future hosting

Choose a supported PHP host with the required extensions, a maintained MySQL-compatible server, HTTPS, a scheduler for any future queued work, writable Laravel storage, and the ability to set the document root to the application’s `public/` directory. The XAMPP 10.4.28 instance serves local development. The intended OurHoster Growth BDIX plan appears in the development brief. Confirm its PHP extensions, document-root setting and resource limits before release.

1. Provision the application database account with access limited to its own schema. Back up application data and uploads before a release.
2. Install locked Composer dependencies with `composer install --no-dev --optimize-autoloader`. Build `public/build` with `npm ci && npm run build` on a build machine and copy the resulting assets. Publish Filament’s assets using `php artisan filament:upgrade` when provisioning.
3. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the HTTPS origin, `SESSION_SECURE_COOKIE=true`, and `SESSION_ENCRYPT=true`. Preserve the application key across deployments. Keep database credentials, SMTP credentials, and private uploads outside the public root.
4. Set PHP limits of `upload_max_filesize=4M` and `post_max_size=16M` with a matching web server upload limit. Enable text compression and caching for immutable assets. Use daily Laravel logs and set retention on the host.
5. Run `php artisan migrate --force`, `php artisan storage:link`, and `php artisan optimize`. Run `php artisan db:seed --force` once for a fresh deployment to add the starting navigation and workshop services. Create administrators using `php artisan autocare:staff` and enroll their authenticator.
6. Verify booking, quote uploads and authorized retrieval, reset email, checkout, stock, tracking, accessibility, sitemap and performance against the actual deployment. Enable public indexing only when the content is approved. Enable the product feed once real published products qualify for it.

Cash on delivery is the implemented payment method. Staff record collection separately from the order’s delivery status. A future SSLCOMMERZ adapter can implement `PaymentMethod` and persist its own authenticated payment state. Production activation requires merchant credentials and a separately verified callback and reconciliation flow.

## Onboard the product catalogue

1. Agree the vendor data format, SKU conventions, price, tax or delivery treatment and inventory source. Keep a snapshot for review.
2. Add manufacturer names and category hierarchy. Enter vehicle makes, models, generations and variants from verified sources.
3. Prepare resized images and alt text. Attach product numbers, technical specifications, conditions, and source-backed fitment to draft products.
4. Review prices and stock, compare sample search and fitment queries against the supplier data, and run checkout in staging. Record exceptions and leave uncertain fitment unverified.
5. Publish approved products in batches. Verify images, metadata, order history, and product feeds for each batch.
