<style>
    .d-head { display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap; margin-bottom:12px; }
    .d-head h1 { margin:0; }
    .d-meta { color:var(--ink-2); font-size:13px; margin-top:2px; }
    .d-actions { display:flex; gap:6px; flex-wrap:wrap; }
    .d-btn { display:inline-flex; align-items:center; gap:6px; padding:8px 14px; border:1px solid var(--line); border-radius:var(--r-sm); background:#fff; color:var(--ink); font-size:13px; font-weight:500; text-decoration:none; box-shadow:0 1px 2px rgba(16,32,29,.05); transition:background .15s, box-shadow .15s; }
    .d-btn:hover { background:#F3F7F6; box-shadow:0 2px 6px rgba(16,32,29,.08); }
    @media (max-width:860px) { .d-btn { min-height:44px; padding:10px 14px; } }
    .d-btn.pri { background:var(--accent); border-color:var(--accent); color:#fff; }
    .d-btn.pri:hover { background:var(--accent-d); }
    .d-btn .n { background:#fff; color:var(--accent-d); border-radius:5px; padding:0 6px; font-size:12px; font-weight:600; }

    .d-kpis { display:grid; grid-template-columns:repeat(var(--c,4),minmax(0,1fr)); gap:16px; margin-bottom:16px; }
    .d-kpi { background:#fff; padding:16px 18px; border:1px solid var(--line-soft); border-radius:var(--r); box-shadow:var(--shadow); }
    .d-kpi .l { font-size:12.5px; color:var(--ink-2); }
    .d-kpi .v { font-size:24px; font-weight:600; letter-spacing:-.015em; margin:2px 0 3px; white-space:nowrap; }
    .d-kpi .n { font-size:12.5px; color:var(--ink-2); }
    .d-kpi .n a { font-weight:500; }
    .d-kh { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:12px; }
    .d-ic { width:40px; height:40px; border-radius:11px; display:grid; place-items:center; flex:none; }
    .d-ic svg { width:21px; height:21px; }
    .d-ic.t-in { background:#E3F1EE; color:#0B5A4D; }
    .d-ic.t-out { background:#E7EBF1; color:#3A4A63; }
    .d-ic.t-net { background:rgba(255,255,255,.16); color:#fff; }
    .d-ic.t-pend { background:#FBF1D4; color:#7A5200; }
    .d-tag { display:inline-flex; align-items:center; gap:6px; padding:3px 9px; border-radius:6px; font-size:12px; font-weight:500; background:#EEF2F1; color:#3F534E; white-space:nowrap; }
    .d-tag.ok { background:#E1F2E8; color:var(--pos); }
    .d-tag.warn { background:#FBF1D4; color:var(--warn); }
    .d-tag.bad { background:#FBE4E1; color:var(--neg); }
    .d-kpi.hero .d-tag { background:rgba(6,40,34,.38); color:#fff; }
    .d-quick { display:flex; justify-content:space-between; align-items:center; gap:10px 16px; flex-wrap:wrap; margin-bottom:16px; }
    .d-quick > span { font-size:13px; color:var(--ink-2); font-weight:500; }
    @media (max-width:980px) { .d-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:480px) { .d-kpis { grid-template-columns:minmax(0,1fr); } }

    .d-grid { display:grid; grid-template-columns:minmax(0,2fr) minmax(0,1fr); gap:16px; margin-bottom:16px; align-items:start; }
    .d-stack { display:grid; gap:16px; min-width:0; }
    .d-grid.even { grid-template-columns:minmax(0,1fr) minmax(0,1fr); align-items:start; }
    @media (max-width:980px) { .d-grid, .d-grid.even { grid-template-columns:minmax(0,1fr); } }

    .d-panel { background:#fff; border:1px solid var(--line-soft); border-radius:var(--r); overflow:hidden; min-width:0; box-shadow:var(--shadow); transition:box-shadow .2s; }
    .d-panel:hover { box-shadow:var(--shadow-up); }
    .d-ph { padding:14px 18px; background:#fff; border-bottom:1px solid var(--line-soft); display:flex; justify-content:space-between; align-items:baseline; gap:8px; flex-wrap:wrap; }
    .d-ph h2 { margin:0; font-size:15px; }
    .d-ph span { font-size:12.5px; color:var(--ink-2); }
    .d-pb { padding:16px 18px; }

    .d-t { width:100%; border-collapse:collapse; font-size:13.5px; }
    .d-t th { font-weight:500; font-size:12.5px; color:var(--ink-2); text-align:left; padding:10px 18px; border-bottom:1px solid var(--line-soft); background:#F6F9F8; white-space:nowrap; }
    .d-t td { padding:12px 18px; border-bottom:1px solid var(--line-soft); vertical-align:middle; }
    .d-t tbody tr:last-child td { border-bottom:0; }
    .d-t .r { text-align:right; white-space:nowrap; }
    .d-t th.r { text-align:right; }
    .d-t tfoot td { font-weight:600; border-top:1px solid var(--line); border-bottom:0; background:#F6F9F9; }
    .d-t tfoot th { text-align:left; padding:12px 18px; font-weight:600; font-size:13.5px; color:var(--ink); background:#F6F9F9; border-top:1px solid var(--line); border-bottom:0; }
    .pos { color:var(--pos); } .neg { color:var(--neg); }
    .d-bar { display:block; height:8px; background:#E4EBE9; min-width:64px; border-radius:4px; overflow:hidden; }
    .d-bar i { display:block; height:100%; background:var(--accent); border-radius:4px; }
    .d-pct { font-size:12.5px; color:var(--ink-2); min-width:32px; text-align:right; }

    .d-leg { display:flex; gap:14px; font-size:12.5px; color:var(--ink-2); margin-bottom:8px; }
    .d-leg i { display:inline-block; width:9px; height:9px; margin-right:5px; vertical-align:-1px; border-radius:3px; }
    .d-chart { display:grid; grid-template-columns:repeat(var(--n),minmax(0,1fr)); gap:16px; height:325px; padding-top:4px; }
    .d-col { display:flex; flex-direction:column; min-width:0; }
    .d-bars { flex:1; display:flex; gap:4px; align-items:flex-end; border-bottom:1px solid var(--line); }
    .d-b { flex:1; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; height:100%; min-width:0; }
    .d-b i { display:block; width:100%; height:var(--h); min-height:2px; border-radius:5px 5px 0 0; }
    .d-b.a i { background:var(--accent); } .d-b.b i { background:#7A8697; }
    .d-b em { font-style:normal; font-size:11.5px; color:var(--ink-2); margin-bottom:3px; white-space:nowrap; }
    .d-lab { text-align:center; font-size:12.5px; margin-top:6px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

    .d-list { margin:0; padding:0; list-style:none; }
    .d-list li { padding:11px 18px; border-bottom:1px solid var(--line-soft); font-size:13.5px; }
    .d-list li:last-child { border-bottom:0; }
    .d-list.cols { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); }
    .d-list.cols li:nth-child(odd) { border-right:1px solid var(--line-soft); }
    .d-list.cols li:nth-last-child(-n+2) { border-bottom:0; }
    .d-sec { border-top:1px solid var(--line); }
    .d-sec .d-ph { background:#FAFAFB; }
    @media (max-width:700px) { .d-list.cols { grid-template-columns:minmax(0,1fr); } .d-list.cols li:nth-child(odd) { border-right:0; } .d-list.cols li:nth-last-child(2) { border-bottom:1px solid var(--line-soft); } }
    .d-list b { font-weight:600; }
    .d-list small { display:block; color:var(--ink-2); font-size:12.5px; }
    ol.d-list { counter-reset:s; }
    ol.d-list li { counter-increment:s; position:relative; padding-left:38px; }
    ol.d-list li::before { content:counter(s); position:absolute; left:18px; top:11px; width:18px; font-weight:600; color:var(--ink-3); }

    .d-big { font-size:30px; font-weight:600; letter-spacing:-.02em; line-height:1.1; }
    .d-sub { color:var(--ink-2); font-size:13px; margin:2px 0 10px; }
    .d-track { height:10px; background:#E4EBE9; border-radius:5px; overflow:hidden; }
    .d-track i { display:block; height:100%; background:var(--accent); }
    .d-track.warn i { background:#C58A00; } .d-track.bad i { background:var(--neg); }
    .d-trio { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1px; background:var(--line); border:1px solid var(--line); margin-top:14px; }
    .d-trio div { background:#fff; padding:8px 10px; }
    .d-trio span { display:block; font-size:12px; color:var(--ink-2); }
    .d-trio b { font-size:13.5px; white-space:nowrap; }

    .d-status { display:flex; gap:10px; align-items:flex-start; padding:13px 16px; border:1px solid; border-radius:var(--r); margin-bottom:16px; }
    .d-status.ok { border-color:#B7DFC9; background:#F1F8F4; }
    .d-status.warn { border-color:#E8CF8E; background:#FBF6E7; }
    .d-status .dot { width:9px; height:9px; border-radius:50%; margin-top:6px; flex:none; }
    .d-status.ok .dot { background:var(--pos); } .d-status.warn .dot { background:#C58A00; }
    .d-status b { display:block; font-size:14px; }
    .d-status span { color:var(--ink-2); font-size:13px; }
    .d-no { display:inline-grid; place-items:center; width:28px; height:28px; border-radius:8px; background:#EEF2F1; color:var(--ink-2); font-size:12px; font-weight:600; margin-right:10px; vertical-align:middle; }
    .d-st { display:inline-flex; align-items:center; gap:7px; padding:3px 10px; border-radius:6px; font-size:12px; font-weight:500; white-space:nowrap; }
    .d-st::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .d-st.ok { background:#E1F2E8; color:var(--pos); } .d-st.bad { background:#FBE4E1; color:var(--neg); } .d-st.none { background:#EEF2F1; color:#3F534E; }
    .d-share { padding:0 0 14px; } .d-share:last-child { padding-bottom:0; }
    .d-share .top { display:flex; justify-content:space-between; gap:10px; font-size:13px; margin-bottom:6px; }
    .d-share .top span:first-child { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .d-share .top span:last-child { color:var(--ink-2); font-weight:500; }
    .d-empty { padding:22px 14px; text-align:center; color:var(--ink-2); }

    /* Gerak (MOTION 2). Tiap animasi punya fungsi:
       rise   : membuka urutan baca, ringkasan angka dulu lalu panel
       grow   : batang dan bar tumbuh dari nol agar perbandingan terasa terbangun dari data
       count  : angka naik ke nilai akhir supaya mata berhenti di angka itu
       Semua mati bila pengguna memilih kurangi gerakan (aturan di layout). */
    @keyframes d-rise { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:none; } }
    @keyframes d-grow-y { from { transform:scaleY(0); } to { transform:scaleY(1); } }
    @keyframes d-grow-x { from { transform:scaleX(0); } to { transform:scaleX(1); } }
    @keyframes d-fade { from { opacity:0; } to { opacity:1; } }
    .d-head { animation:d-rise .28s ease-out both; }
    .d-kpis { animation:d-rise .32s ease-out .05s both; }
    .d-grid > .d-panel:nth-child(1), main > .d-panel, .d-status { animation:d-rise .34s ease-out .14s both; }
    .d-grid > .d-panel:nth-child(2) { animation:d-rise .34s ease-out .22s both; }
    .d-b i { transform-origin:bottom; animation:d-grow-y .7s cubic-bezier(.2,.7,.2,1) .35s both; }
    .d-b.b i { animation-delay:.45s; }
    .d-b em { animation:d-fade .3s ease-out 1s both; }
    .d-bar i, .d-track i { transform-origin:left; animation:d-grow-x .7s cubic-bezier(.2,.7,.2,1) .4s both; }
    .d-kpi { transition:background .15s, box-shadow .2s; }
    .d-kpi:hover { box-shadow:var(--shadow-up); }
    /* Satu sel utama per layar (saldo): isi hijau tua supaya mata mendarat di sana dulu. Defisit berubah merah, bukan hanya angka. */
    .d-kpi.hero { background:var(--accent); }
    .d-kpi.hero:hover { background:var(--accent-d); box-shadow:var(--shadow-up); }
    .d-kpi.hero.bad { background:var(--neg); }
    .d-kpi.hero.bad:hover { background:#8E1B12; }
    .d-kpi.hero { border-color:transparent; }
    .d-kpi.hero .l, .d-kpi.hero .n { color:#E6F3F0; }
    .d-kpi.hero .v { color:#fff; }
    .d-b i { transition:filter .15s; }
    .d-b:hover i { filter:brightness(.88); }
</style>

<script>
function dCount() {
    if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var els = document.querySelectorAll('[data-count]');
    function fmt(n, kind) {
        var neg = n < 0, d = String(Math.abs(Math.round(n))).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return (kind === 'rp' ? 'Rp ' : '') + (neg ? '-' : '') + d;
    }
    els.forEach(function (el) {
        var to = parseFloat(el.getAttribute('data-count')), kind = el.getAttribute('data-fmt');
        if (!isFinite(to) || to === 0) return;
        var finalText = el.textContent;
        var sr = document.createElement('span'); sr.className = 'sr-only'; sr.textContent = finalText;
        var vis = document.createElement('span'); vis.setAttribute('aria-hidden', 'true'); vis.textContent = fmt(0, kind);
        el.textContent = ''; el.appendChild(sr); el.appendChild(vis);
        var t0 = null, dur = 800;
        function step(t) {
            if (t0 === null) t0 = t;
            var k = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - k, 3);
            vis.textContent = k < 1 ? fmt(to * e, kind) : finalText;
            if (k < 1) requestAnimationFrame(step);
        }
        setTimeout(function () { requestAnimationFrame(step); }, 150);
    });
}
// Skrip ini dimuat sebelum kartu angka ada di halaman, jadi tunggu DOM selesai.
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', dCount); else dCount();
</script>
