# PSFM Production Deploy Checklist

Use this checklist after pushing the updated code to the production server.

## 1. Pull the updated code

Confirm the live Laravel root first. The production directory must contain `artisan`, `.env`, `app/`, `config/`, `routes/`, and `resources/views/`.

```bash
cd __CONFIRMED_PREMIUM_ROOT__
git pull
```

If Composer dependencies changed:

```bash
composer install --no-dev --optimize-autoloader
```

If frontend assets changed and the project uses a build step in production:

```bash
npm install
npm run build
```

## 2. Run database migrations

The careers module adds new tables/columns and must be migrated before testing:

```bash
php artisan migrate --force
```

## 3. Clear Laravel caches before smoke testing

```bash
php artisan optimize:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

## 4. Rebuild caches only after the site is verified

Run these only if the site is healthy after the smoke test:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 5. If PHP-FPM / OPCache is used

Application changes can appear stale even after Laravel cache clear. Reload PHP-FPM if server access allows it:

```bash
sudo service php8.4-fpm reload
```

If sudo is not available, ask hosting support to reload PHP-FPM / clear OPCache for the domain.

## 6. Smoke test routes after deployment

Public routes:

- `/`
- `/about`
- `/service`
- `/careers`
- `/job-apply`
- `/locations`
- `/contact`

Admin routes:

- `/admin/login`
- `/admin/dashboard/careers`
- `/admin/dashboard/job_apply`
- `/admin/dashboard/review`

## 7. Careers module specific checks

- Create one test career opening in admin.
- Confirm it appears on `/careers`.
- Submit one test application.
- Confirm it appears in `Career Applications` inside admin.

## 8. Review/testimonial category checks

- Edit one review in admin.
- Set the category/label from the new standardized dropdown.
- Confirm the homepage testimonial slider shows the label correctly.

## 9. Homepage logo section checks

- Confirm logos are centered and aligned.
- Verify grayscale/hover behavior works on desktop.
- Verify the logo strip remains readable on mobile.

## 10. If production still shows old templates

The likely causes are:

- old compiled Blade cache
- stale Laravel route/config cache
- stale PHP OPCache
- partial deploy that missed updated Blade files

In that case, re-run:

```bash
php artisan optimize:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

Then reload PHP-FPM / ask hosting support to clear PHP opcode cache.
