<style>
    #nprogress {
        display: none !important;
    }

    #akm-admin-topbar-loader {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0%;
        opacity: 0;
        z-index: 99999;
        pointer-events: none;
        background: linear-gradient(90deg, #f59e0b, #fbbf24, #d97706);
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.75), 0 0 4px rgba(245, 158, 11, 0.5);
        transition: width 220ms ease-out, opacity 200ms ease;
    }

    #akm-admin-topbar-loader.is-active {
        opacity: 1;
    }
</style>

<div id="akm-admin-topbar-loader" aria-hidden="true"></div>

<script>
(() => {
    if (window.__akmTopLoaderInit) return;
    window.__akmTopLoaderInit = true;

    let activeCount = 0;
    let progress = 0;
    let trickleTimer = null;
    let hideTimer = null;

    const getBar = () => document.getElementById('akm-admin-topbar-loader');

    const start = () => {
        const bar = getBar();
        if (!bar) return;

        activeCount++;
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }

        if (activeCount === 1) {
            progress = 18;
            bar.style.transition = 'none';
            bar.style.width = '18%';
            bar.classList.add('is-active');
            void bar.offsetWidth;
            bar.style.transition = 'width 240ms ease-out, opacity 200ms ease';

            if (trickleTimer) clearInterval(trickleTimer);
            trickleTimer = setInterval(() => {
                if (progress < 88) {
                    progress += Math.max(1.5, (90 - progress) * 0.14);
                    bar.style.width = progress.toFixed(1) + '%';
                }
            }, 180);
        }
    };

    const done = (force = false) => {
        const bar = getBar();
        if (!bar) return;

        activeCount = force ? 0 : Math.max(0, activeCount - 1);
        if (activeCount > 0) return;

        if (trickleTimer) {
            clearInterval(trickleTimer);
            trickleTimer = null;
        }

        progress = 100;
        bar.style.width = '100%';
        hideTimer = setTimeout(() => {
            bar.classList.remove('is-active');
            setTimeout(() => {
                if (activeCount === 0) {
                    bar.style.width = '0%';
                }
            }, 220);
        }, 160);
    };

    // Livewire SPA navigation events
    document.addEventListener('livewire:navigate', start);
    document.addEventListener('livewire:navigating', start);
    document.addEventListener('livewire:navigated', () => done(true));

    // Livewire XHR component requests (table filters, search, saves, modals)
    const hookLivewire = () => {
        if (!window.Livewire || typeof window.Livewire.hook !== 'function') return;
        window.Livewire.hook('request', ({ respond, succeed, fail }) => {
            let finished = false;
            const finishOnce = () => {
                if (finished) return;
                finished = true;
                done();
            };
            start();
            if (typeof respond === 'function') respond(finishOnce);
            if (typeof succeed === 'function') succeed(finishOnce);
            if (typeof fail === 'function') fail(finishOnce);
        });
    };

    if (window.Livewire) {
        hookLivewire();
    } else {
        document.addEventListener('livewire:init', hookLivewire);
    }

    // Fallback for full-page navigations
    window.addEventListener('beforeunload', () => start());
    window.addEventListener('pageshow', () => done(true));
})();
</script>
