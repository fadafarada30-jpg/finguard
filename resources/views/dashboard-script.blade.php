<script>
(function () {
    var root = document.getElementById('hq');
    var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fmt = new Intl.NumberFormat('id-ID');

    /* sorotan cahaya mengikuti kursor di tiap kartu */
    root.querySelectorAll('.hq-card, .hq-kpi, .hq-hero').forEach(function (el) {
        el.addEventListener('mousemove', function (e) {
            var r = el.getBoundingClientRect();
            el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
    });

    /* angka berhitung naik */
    root.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseFloat(el.dataset.count) || 0, rp = el.dataset.rp === '1';
        var show = function (v) { el.textContent = (rp ? (v < 0 ? '-Rp ' : 'Rp ') : '') + fmt.format(Math.abs(Math.round(v))); };
        if (reduce) { show(target); return; }
        var t0 = null, dur = 1300;
        show(0);
        requestAnimationFrame(function step(ts) {
            if (!t0) t0 = ts;
            var p = Math.min((ts - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
            show(target * e);
            if (p < 1) requestAnimationFrame(step); else show(target);
        });
    });

    /* batang dan progress tumbuh */
    requestAnimationFrame(function () { requestAnimationFrame(function () { root.classList.add('go'); }); });
})();
</script>
