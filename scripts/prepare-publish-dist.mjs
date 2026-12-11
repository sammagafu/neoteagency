import { cpSync, existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const root = process.cwd();
const publicDir = join(root, 'public');
const distDir = join(root, 'dist');
const manifestPath = join(publicDir, 'build', 'manifest.json');

if (!existsSync(publicDir)) {
    console.error('prepare-publish-dist: public/ is missing');
    process.exit(1);
}

if (!existsSync(manifestPath)) {
    console.error('prepare-publish-dist: public/build/manifest.json missing — run vite build first');
    process.exit(1);
}

const manifest = JSON.parse(readFileSync(manifestPath, 'utf8'));
const cssEntry = manifest['resources/css/app.css']?.file;
const jsEntry = manifest['resources/js/app.js']?.file;
const jsCss = manifest['resources/js/app.js']?.css ?? [];

if (!cssEntry || !jsEntry) {
    console.error('prepare-publish-dist: vite manifest missing css/js entries');
    process.exit(1);
}

rmSync(distDir, { recursive: true, force: true });
mkdirSync(distDir, { recursive: true });

// Static asset trees the marketing shell needs
for (const folder of ['build', 'fonts', 'images', 'videos']) {
    const src = join(publicDir, folder);
    if (existsSync(src)) {
        cpSync(src, join(distDir, folder), { recursive: true });
    }
}

for (const file of ['favicon.ico', 'robots.txt']) {
    const src = join(publicDir, file);
    if (existsSync(src)) {
        cpSync(src, join(distDir, file));
    }
}

// Relative URLs so GitHub Pages project sites (/neoteagency/) resolve correctly
const stylesheetLinks = [cssEntry, ...jsCss]
    .map((file) => `    <link rel="stylesheet" href="./build/${file}">`)
    .join('\n');

const html = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Neotelabs — We innovate</title>
    <meta name="description" content="A digital growth partner turning brand ambition into experiences that convert.">
    <link rel="icon" type="image/svg+xml" href="./images/brand/favicon.svg">
${stylesheetLinks}
</head>
<body class="min-h-screen bg-paper text-ink">
    <div id="site-loader" class="site-loader" data-site-loader role="status" aria-live="polite" aria-label="Loading Neotelabs">
        <div class="site-loader__inner">
            <img src="./images/brand/logo.svg" alt="" class="site-loader__mark" width="160" height="36">
            <p class="site-loader__word">Neotelabs</p>
            <div class="site-loader__bar" aria-hidden="true"><span class="site-loader__bar-fill"></span></div>
        </div>
    </div>

    <header class="fixed inset-x-0 top-0 z-50 is-on-dark text-paper">
        <div class="site-container flex h-14 items-center justify-between lg:h-16">
            <a href="./" aria-current="page">
                <img src="./images/brand/logo.svg" alt="Neotelabs" class="h-6 w-auto sm:h-7">
            </a>
            <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
                <a class="nav-link text-[12px] font-medium uppercase tracking-[0.14em]" href="#work">Work</a>
                <a class="nav-link text-[12px] font-medium uppercase tracking-[0.14em]" href="#studio">About</a>
                <a class="nav-link text-[12px] font-medium uppercase tracking-[0.14em]" href="#contact">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="relative min-h-[100svh] overflow-hidden bg-ink text-paper" data-reel-hero>
            <div class="absolute inset-0">
                <video class="hero-video" autoplay muted loop playsinline preload="auto" poster="./videos/hero-poster.jpg">
                    <source src="./videos/hero-loop.mp4" type="video/mp4">
                </video>
                <div class="absolute inset-0 bg-ink/20"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-ink/75 via-ink/15 to-ink/30"></div>
                <div class="grain absolute inset-0"></div>
            </div>
            <div class="site-container relative flex min-h-[100svh] flex-col justify-end pb-12 pt-28 lg:pb-16 lg:pt-32">
                <p class="font-display text-[clamp(3.5rem,12vw,9.5rem)] font-bold tracking-tight text-paper" style="line-height: 0.9;">Neotelabs</p>
                <div class="mt-8 flex flex-col gap-8 lg:mt-10 lg:flex-row lg:items-end lg:justify-between">
                    <p class="max-w-xl text-xl font-light leading-snug text-paper/85 sm:text-2xl">
                        We bridge
                        <span class="hero-word hero-word--a font-medium">Products</span>
                        &amp;
                        <span class="hero-word hero-word--b font-medium">Customers</span>
                        — from Dar es Salaam to the brands that need to grow.
                    </p>
                    <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
                        <a href="#work" class="text-sm font-medium uppercase tracking-[0.18em] text-paper underline underline-offset-8">Explore work</a>
                        <button type="button" data-watch-reel class="text-sm font-medium uppercase tracking-[0.18em] text-paper/55">Sound on</button>
                    </div>
                </div>
            </div>
        </section>

        <section id="studio" class="site-container py-24 lg:py-32">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                <p class="eyebrow lg:col-span-3">Studio</p>
                <p class="max-w-3xl text-balance font-display text-[clamp(1.65rem,3vw,2.75rem)] font-bold tracking-tight text-ink lg:col-span-9" style="line-height: 1.2;">
                    A digital growth partner turning brand ambition into experiences that convert.
                </p>
            </div>
        </section>

        <section id="work" class="site-container pb-28 lg:pb-36">
            <p class="eyebrow">Work</p>
            <h2 class="mt-3 display-md">Projects that moved the needle</h2>
            <p class="mt-6 max-w-2xl text-lg font-light text-ink/70">
                Case studies, insights, and the full CMS live on the Laravel / cPanel deployment. This GitHub Pages preview highlights the brand experience and motion.
            </p>
            <div class="mt-12 grid gap-6 sm:grid-cols-2">
                <article class="overflow-hidden bg-ink text-paper">
                    <img src="./images/portfolio/work-1.png" alt="Taskly Dashboard" class="aspect-[16/10] w-full object-cover">
                    <div class="p-6">
                        <p class="text-xs uppercase tracking-[0.2em] text-paper/55">Taskly</p>
                        <h3 class="mt-2 font-display text-2xl font-bold">Taskly Dashboard</h3>
                    </div>
                </article>
                <article class="overflow-hidden bg-ink text-paper">
                    <img src="./images/portfolio/work-2.png" alt="Film & Art Festival" class="aspect-[16/10] w-full object-cover">
                    <div class="p-6">
                        <p class="text-xs uppercase tracking-[0.2em] text-paper/55">City Arts</p>
                        <h3 class="mt-2 font-display text-2xl font-bold">Film &amp; Art Festival</h3>
                    </div>
                </article>
            </div>
        </section>

        <section id="contact" class="border-t border-ink/10 bg-ink text-paper">
            <div class="site-container py-20 lg:py-28">
                <p class="display-md max-w-3xl text-balance">Ready to bridge your product to the people who need it?</p>
                <a href="mailto:info@neotelabs.co.tz" class="mt-10 inline-block text-sm font-medium uppercase tracking-[0.18em] text-paper underline underline-offset-8">info@neotelabs.co.tz</a>
            </div>
        </section>
    </main>

    <script type="module" src="./build/${jsEntry}"></script>
</body>
</html>
`;

writeFileSync(join(distDir, 'index.html'), html);
console.log('prepare-publish-dist: wrote static dist/ with index.html');
