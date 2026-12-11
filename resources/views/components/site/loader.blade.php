<div
    id="site-loader"
    class="site-loader"
    data-site-loader
    role="status"
    aria-live="polite"
    aria-label="Loading {{ $site['site_name'] ?? 'Neotelabs' }}"
>
    <div class="site-loader__inner">
        <img
            src="{{ asset('images/brand/logo.svg') }}"
            alt=""
            class="site-loader__mark"
            width="160"
            height="36"
        >
        <p class="site-loader__word">{{ $site['site_name'] ?? 'Neotelabs' }}</p>
        <div class="site-loader__bar" aria-hidden="true">
            <span class="site-loader__bar-fill"></span>
        </div>
    </div>
</div>
