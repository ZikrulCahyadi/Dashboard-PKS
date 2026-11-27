/*! instant-navigation - prefetch on hover & idle for lightning menu transitions */
(function() {
    if (window.__instantNavLoaded) return;
    window.__instantNavLoaded = true;

    const prefetched = new Set();
    let timer = null;

    function canPrefetch(a) {
        if (!a || !a.href) return false;
        try {
            if (a.origin !== window.location.origin) return false;
            if (a.hasAttribute('download') || a.target === '_blank') return false;
            const path = a.pathname.toLowerCase();
            if (path.includes('logout') || path.includes('destroy') || path.includes('delete') || path.includes('download')) return false;
            if (a.href === window.location.href || prefetched.has(a.href)) return false;
            return true;
        } catch (e) {
            return false;
        }
    }

    function prefetch(url) {
        if (prefetched.has(url)) return;
        prefetched.add(url);
        const link = document.createElement('link');
        link.rel = 'prefetch';
        link.href = url;
        link.as = 'document';
        document.head.appendChild(link);
    }

    document.addEventListener('mouseover', function(e) {
        const a = e.target.closest('a');
        if (!canPrefetch(a)) return;
        timer = setTimeout(function() {
            prefetch(a.href);
        }, 65);
    }, { passive: true });

    document.addEventListener('mouseout', function(e) {
        if (timer) clearTimeout(timer);
    }, { passive: true });

    document.addEventListener('touchstart', function(e) {
        const a = e.target.closest('a');
        if (!canPrefetch(a)) return;
        prefetch(a.href);
    }, { passive: true });

    // Idle background prefetch for sidebar menu links (1 second after page is ready)
    function prefetchSidebarMenus() {
        const sidebarLinks = document.querySelectorAll('aside a.sb-link');
        let delay = 300;
        sidebarLinks.forEach(function(a) {
            if (canPrefetch(a)) {
                setTimeout(function() {
                    prefetch(a.href);
                }, delay);
                delay += 300; // stagger requests smoothly
            }
        });
    }

    if (document.readyState === 'complete') {
        setTimeout(prefetchSidebarMenus, 1000);
    } else {
        window.addEventListener('load', function() {
            setTimeout(prefetchSidebarMenus, 1000);
        });
    }
})();
