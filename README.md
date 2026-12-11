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

## Deploy to cPanel (GitHub Actions)

Once repo secrets are set, **push to `main`** (or **Actions → Deploy to cPanel → Run workflow**) ships the site over SSH. The workflow builds assets, rsyncs code, runs migrations + caches, and **never overwrites** `.env` or uploaded images.

Required secrets (Settings → Secrets and variables → Actions):

| Secret | Purpose |
|--------|---------|
| `CPANEL_SSH_KEY` | Private key for SSH to the cPanel account |
| `CPANEL_HOST` | SSH hostname |
| `CPANEL_USER` | cPanel SSH username |

Optional: `CPANEL_PORT` (default `22`), `CPANEL_PATH` (default `neoteagency`), `CPANEL_PHP` (default `php`).

Server log: `tail -20 ~/logs/deploy-neoteagency.log`

## GitHub Pages (static preview)

Pushing to `master` or `cursor/laravel-tailwind-agency-df84` runs `.github/workflows/pages.yml` for a static brand preview. Full CMS stays on cPanel.

One-time: **Settings → Pages → Source: GitHub Actions**.

## cPanel (manual)

See [DEPLOY-CPANEL.md](DEPLOY-CPANEL.md) for first-time server setup (document root, `.env`, cron).
