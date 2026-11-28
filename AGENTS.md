# Auto Care

Read docs/PLAN.md and docs/PROJECT_BRAIN.md before resuming work. Update the checklist as each stage is verified.

The application is Laravel with server-rendered Blade, Vite, React/TypeScript islands and Filament. Run PHP 8.4 locally and point the web server at public/. Keep .env, database files, private uploads and customer data outside the web root and Git.

Keep the local catalogue empty. Put fictional stock, prices, vehicles and fitment into isolated tests only. Store money as integer BDT minor units. Reuse the catalogue query for storefront and API, and keep inventory changes in the checkout transaction. Use the approved crimson palette and preserve the client logo when supplied.

Run npm run check, npm run build and php artisan test before handover. Tests must use an isolated database.
