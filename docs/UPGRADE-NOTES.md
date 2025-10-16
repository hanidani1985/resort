# Upgrade Notes

## family-upgrade

- Initial branch setup; see subsequent entries per feature step.
- Step 1: Added multisite spine (run: `php artisan migrate` then `php artisan db:seed`).
- Step 2: Expanded permissions & roles (rerun: `php artisan db:seed`).
- Step 3a: Added service domain tables/models (run: `php artisan migrate`).
- Step 3b: Added service helpers (env: `VOUCHER_SECRET`, run: `composer install` after pulling).
