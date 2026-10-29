import Alpine from 'alpinejs';
import { toBlob, toPng } from 'html-to-image';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.htmlToImage = { toBlob, toPng };
window.Chart = Chart;

// Global Chart.js animation: 800ms easeOutQuart (honors prefers-reduced-motion)
if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    Chart.defaults.animation = false;
} else if (Chart.defaults && Chart.defaults.animation) {
    Chart.defaults.animation.duration = 800;
    Chart.defaults.animation.easing = 'easeOutQuart';
}

// Global helper for button copy success feedback (green checkmark for 1.5s)
window.markButtonCopied = function(btn) {
    if (!btn || btn.dataset.isCopySuccess === 'true') return;
    btn.dataset.isCopySuccess = 'true';

    const origSvg = btn.querySelector('svg');
    if (origSvg) {
        const checkSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        checkSvg.setAttribute('class', (origSvg.getAttribute('class') || 'w-4 h-4') + ' text-emerald-600');
        checkSvg.setAttribute('fill', 'none');
        checkSvg.setAttribute('stroke', 'currentColor');
        checkSvg.setAttribute('viewBox', '0 0 24 24');
        checkSvg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>';

        origSvg.style.display = 'none';
        origSvg.parentNode.insertBefore(checkSvg, origSvg);

        setTimeout(() => {
            checkSvg.remove();
            origSvg.style.display = '';
            delete btn.dataset.isCopySuccess;
        }, 1500);
    }
};

Alpine.start();

// ─── Global Chart Responsiveness ────────────────────────────────────────────
// Resize SEMUA Chart.js instance aktif setiap kali layout berubah.
// Covers: window resize, sidebar collapse/expand, zoom browser, dll.

function resizeAllCharts() {
    // Chart.instances adalah registry semua chart aktif di Chart.js 4.x
    const instances = Chart.instances;
    if (!instances) return;
    Object.values(instances).forEach(function(chart) {
        try {
            if (chart && chart.canvas && chart.canvas.closest) {
                // Hanya resize jika canvas-nya benar-benar visible
                var parent = chart.canvas.parentElement;
                if (parent && parent.offsetWidth > 0) {
                    chart.resize();
                }
            }
        } catch (e) { /* ignore */ }
    });
}

// Debounce: tunggu 150ms setelah event terakhir baru resize
var _chartResizeTimer = null;
function debouncedResizeAllCharts() {
    clearTimeout(_chartResizeTimer);
    _chartResizeTimer = setTimeout(resizeAllCharts, 150);
}

// 1. Resize saat window berubah ukuran
window.addEventListener('resize', debouncedResizeAllCharts);

// 2. Resize saat layout berubah (sidebar collapse, fullscreen toggle, dll)
document.addEventListener('DOMContentLoaded', function () {
    if (window.ResizeObserver) {
        var ro = new ResizeObserver(debouncedResizeAllCharts);

        // Observe <main> - ini yang paling penting karena berubah ukuran
        // saat sidebar muncul/hilang (fullscreen toggle) atau window resize
        var mainEl = document.querySelector('main');
        if (mainEl) ro.observe(mainEl);

        // Observe <aside> sidebar - berubah saat visible/hidden
        var asideEl = document.querySelector('aside');
        if (asideEl) ro.observe(asideEl);
    }

    // Fullscreen change (ketika sidebar hilang, main melebar)
    document.addEventListener('fullscreenchange', debouncedResizeAllCharts);
    document.addEventListener('webkitfullscreenchange', debouncedResizeAllCharts);
});
