<style>
    #nprogress {
        display: none !important;
    }

    #akm-admin-kettle-loader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        pointer-events: none;
        opacity: 0;
        transition: opacity 220ms ease;
    }

    #akm-admin-kettle-loader.is-visible {
        opacity: 1;
    }

    #akm-admin-kettle-loader .akm-kettle-wrap {
        transform: translateY(8px) scale(0.9);
        transition: transform 240ms ease;
    }

    #akm-admin-kettle-loader.is-visible .akm-kettle-wrap {
        transform: translateY(0) scale(1);
    }

    @keyframes akmKettlePulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.55; }
    }

    #akm-admin-kettle-loader img {
        width: 7rem;
        height: 7rem;
        object-fit: contain;
        user-select: none;
        filter: drop-shadow(0 8px 24px rgba(0, 0, 0, 0.2));
        animation: akmKettlePulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>

<div id="akm-admin-kettle-loader" role="status" aria-live="polite" aria-hidden="true">
    <div class="akm-kettle-wrap">
        <img src="/images/lazy-load-kettle.png" alt="Loading..." />
    </div>
</div>

<script>
(() => {
    if (window.__akmAdminKettleLoaderInit) return;
    window.__akmAdminKettleLoaderInit = true;

    let activeCount = 0;
    let isShowing = false;
    let showTime = 0;
    let debounceTimer = null;
    let hideTimer = null;
    let safetyTimer = null;

    const getLoader = () => document.getElementById('akm-admin-kettle-loader');

    const start = () => {
        activeCount++;
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
        if (safetyTimer) clearTimeout(safetyTimer);
        safetyTimer = setTimeout(() => done(true), 12000);

        if (activeCount === 1 && !isShowing && !debounceTimer) {
            debounceTimer = setTimeout(() => {
                debounceTimer = null;
                if (activeCount <= 0) return;
                const el = getLoader();
                if (!el) return;
                isShowing = true;
                showTime = Date.now();
                el.classList.add('is-visible');
            }, 80);
        }
    };

    const done = (force = false) => {
        activeCount = force ? 0 : Math.max(0, activeCount - 1);
        if (activeCount > 0) return;

        if (safetyTimer) {
            clearTimeout(safetyTimer);
            safetyTimer = null;
        }
        if (debounceTimer) {
            clearTimeout(debounceTimer);
            debounceTimer = null;
        }

        const el = getLoader();
        if (!el) {
            isShowing = false;
            return;
        }

        if (isShowing) {
            const elapsed = Date.now() - showTime;
            const remaining = Math.max(0, 250 - elapsed);
            hideTimer = setTimeout(() => {
                el.classList.remove('is-visible');
                isShowing = false;
            }, remaining);
        } else {
            el.classList.remove('is-visible');
        }
    };

    // Livewire SPA navigation events
    document.addEventListener('livewire:navigate', start);
    document.addEventListener('livewire:navigating', start);
    document.addEventListener('livewire:navigated', () => done(true));

    // Livewire XHR requests (filters, search, saves, modals, lazy widgets)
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

    window.addEventListener('pageshow', () => done(true));
})();
</script>


