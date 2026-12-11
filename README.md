# Neotelabs

Digital agency website rebuilt on **Laravel** + **Tailwind CSS**, with a secured admin CMS for managing the public site. Ready for **cPanel** hosting.

## Stack

- Laravel 13
- Tailwind CSS 3
- Blade templates
- SQLite locally / MySQL on cPanel
- Vite asset pipeline

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

- Site: http://127.0.0.1:8000  
- Admin: http://127.0.0.1:8000/login  

To create the first admin during seed, set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before running `php artisan migrate --seed`.

## What admins can manage

Projects, insights, services, team, contact messages, categories, site-wide settings, **clients**, and **project reports**.

### Automatic client reports

1. Create a client under Admin → Clients.
2. Attach the client to a project and enable **Auto weekly** / **Auto monthly**.
3. Keep **progress notes** updated — they feed the email body.
4. On cPanel, add the Laravel scheduler cron (see `DEPLOY-CPANEL.md`).

Manual send is available from Admin → Reports or the project edit screen.

### Motion

The public site uses WOW-style scroll animations (Animate.css) and parallax hero layers.

## GitHub Pages (static preview)

Pushing to `master` or `cursor/laravel-tailwind-agency-df84` runs `.github/workflows/pages.yml`, which builds the static marketing shell into `dist/` and deploys it.

One-time setup in the repo: **Settings → Pages → Build and deployment → Source: GitHub Actions**.

The full Laravel CMS still belongs on cPanel (see below). Pages is the public brand preview only.

## cPanel

See [DEPLOY-CPANEL.md](DEPLOY-CPANEL.md) for production deployment steps.
