# Upgrade Notes

## family-upgrade

- Initial branch setup; see subsequent entries per feature step.
- Step 1: Added multisite spine (run: `php artisan migrate` then `php artisan db:seed`).
- Step 2: Expanded permissions & roles (rerun: `php artisan db:seed`).
- Step 3a: Added service domain tables/models (run: `php artisan migrate`).
- Step 3b: Added service helpers (env: `VOUCHER_SECRET`, run: `composer install` after pulling).
- Step 3c: Introduced service controllers/ui + demo seed (run: `php artisan migrate --path=database/migrations/2025_03_20_010000_create_service_domains.php` and `php artisan db:seed`).
- Step 4: Added locations module (run: `php artisan migrate --path=database/migrations/2025_10_16_074233_create_locations_table.php` then `php artisan db:seed`).
- Step 5a: Added unified bookings calendar & drag/drop updates (assets: `npm run dev` or rebuild Vite bundle if needed`).
- Demo seed data maintained via `DemoDataSeeder` (run standard `php artisan db:seed`).
- Added contract template manager & voucher list (permissions: `manage_contracts`, `view_billing`).
