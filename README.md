# Auto Care

A local storefront and workshop system for Autocare Automobile Workshop in Baridhara, Dhaka. It includes a responsive crimson storefront, vehicle and parts search, workshop enquiries, customer accounts, guest and signed-in checkout, and a Filament staff panel.

- Storefront at [127.0.0.1:8080](http://127.0.0.1:8080/)
- Staff panel at [127.0.0.1:8080/admin](http://127.0.0.1:8080/admin)
- Versioned HTTP endpoints under `/api/v1`
- Workshop time zone `Asia/Dhaka` and currency BDT

The baseline seeder intentionally contains zero products, brands, prices, stock, vehicles or fitment records. The main local database currently includes two clearly labeled sample products for visual review through the opt-in `DemoCatalogSeeder`; they are not approved inventory. Category and service navigation is populated. The storefront uses credited and original development imagery, and the workshop page uses labeled development illustrations. The official logo and photos of the shop and its vehicles are pending.

## Start the local application

On the configured Mac, run from this checkout.

```sh
./scripts/dev
```

This starts the project’s MariaDB instance if needed and serves the Laravel `public/` directory on loopback. The database uses XAMPP’s MariaDB executable and `.local/db` on port 3307. XAMPP’s original database directory and Apache configuration stay separate. Stop the storefront with Ctrl+C and stop its project database with `./scripts/local-db stop`.

### Set up a fresh checkout

Use PHP 8.4 with intl, PDO MySQL, fileinfo, GD, mbstring, OpenSSL and zip, then install Composer, Node.js and npm. The Mac scripts detect PHP installed as Homebrew `php@8.4`. XAMPP provides the MariaDB binaries. Set `AUTOCARE_XAMPP` if installed at another path.

```sh
export PATH="/opt/homebrew/opt/php@8.4/bin:/opt/homebrew/bin:$PATH"
python3 scripts/setup-local-db.py
composer install
php artisan key:generate
php artisan key:generate --env=testing
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
./scripts/dev
```

To add the two local visual-review products after the baseline seed, run:

```sh
php artisan db:seed --class=DemoCatalogSeeder
```

The setup script generates dedicated database credentials in ignored, owner-readable environment files. It creates service categories and parts navigation through the seeder. For a separately managed MySQL-compatible server, provision the two databases and accounts first, then configure the files manually from `.env.example`. Keep the dedicated test schema and test username in `.env.testing`.

### Create staff access

```sh
php artisan autocare:staff
php artisan autocare:staff --role=workshop
```

Enter the staff member’s own email and a unique password when prompted. The workshop role can manage workshop records. The administrator role manages all operations. The staff panel uses its own session guard and provides authenticator setup with recovery codes under **Profile**. Authenticator enrollment is required in production and can be required locally with `AUTOCARE_ADMIN_MFA_REQUIRED=true`.

## Run checks

Run checks after starting the project database. Install Chrome or Playwright’s Chromium for the browser suite. PHPUnit and Playwright share the dedicated test schema, so run the commands sequentially.

```sh
npm run check
npm run build
php artisan test
npm run test:browser
vendor/bin/pint --test
composer audit
npm audit --omit=dev
```

PHPUnit verifies that its connection points to the dedicated database and user before running migrations. Playwright runs on port 8081 against that account. Browser fixture records stay in the test database.

## Handover

- [Stage plan and acceptance checklist](docs/PLAN.md)
- [Project notes and source map](docs/PROJECT_BRAIN.md)
- [Design and image provenance](docs/DESIGN_SYSTEM.md)
- [Database and relationship diagram](docs/DATABASE.md)
- [HTTP API](docs/API.md)
- [Verification and performance](docs/VERIFICATION.md)
- [Production setup and catalogue onboarding](docs/DEPLOYMENT.md)
