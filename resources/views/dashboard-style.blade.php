<style>
    .d-head { display:flex; justify-content:space-between; align-items:flex-end; gap:16px 24px; flex-wrap:wrap; margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid var(--line); }
    .d-head h1 { margin:0; }
    .d-meta { color:var(--ink-2); font-size:13.5px; margin-top:6px; }
    .d-actions { display:flex; gap:10px; flex-wrap:wrap; }
    .d-btn { display:inline-flex; align-items:center; gap:7px; min-height:42px; padding:9px 18px; border:1px solid #A7B8B4; border-radius:var(--r-sm); background:#fff; color:var(--ink); font-size:13.5px; font-weight:500; text-decoration:none; transition:background .12s, border-color .12s; }
    .d-btn:hover { background:#EFF4F2; border-color:#6B847E; }
    .d-btn:active { background:#E3ECE9; }
    @media (max-width:860px) { .d-btn { min-height:44px; padding:10px 18px; } }
    .d-btn.pri { background:var(--accent); border-color:var(--accent); border-radius:var(--r-pill); padding:9px 22px; color:#fff; }
    .d-btn.pri:hover { background:var(--accent-d); border-color:var(--accent-d); }
    .d-btn.pri:active { background:var(--accent-a); }
    .d-btn .n { background:#fff; color:var(--accent-d); border-radius:var(--r-pill); padding:1px 8px; font-size:12px; font-weight:600; }

    .d-band { display:grid; grid-template-columns:minmax(0,1.65fr) minmax(0,1fr); gap:20px; margin-bottom:28px; }
    .d-ledger { background:#fff; border:1px solid var(--line); border-radius:var(--r-lg); display:grid; grid-template-columns:minmax(0,1.15fr) minmax(0,1fr); overflow:hidden; }
    .d-focal { padding:28px 30px; background:var(--deep); color:#fff; display:flex; flex-direction:column; justify-content:space-between; gap:14px; }
    .d-focal.bad { background:var(--neg); }
    .d-focal .l { font-size:13px; color:#C5DDD7; }
    .d-focal .v { font-size:34px; font-weight:600; letter-spacing:-.025em; line-height:1.12; white-space:nowrap; }
    .d-focal .n { font-size:13px; color:#C5DDD7; display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .d-focal .d-tag { background:rgba(255,255,255,.14); color:#fff; }

    .d-subgrid { display:grid; grid-template-rows:1fr 1fr; }
    .d-cell { padding:22px 26px; display:flex; flex-direction:column; justify-content:center; }
    .d-cell + .d-cell { border-top:1px solid var(--line-soft); }
    .d-cell .l { font-size:13px; color:var(--ink-2); }
    .d-cell .v { font-size:21px; font-weight:600; letter-spacing:-.015em; margin-top:4px; white-space:nowrap; }
    .d-cell .n { font-size:12.5px; color:var(--ink-3); margin-top:4px; }

    .d-queue { background:#fff; border:1px solid var(--line); border-radius:var(--r-lg); padding:26px 28px; display:flex; flex-direction:column; justify-content:space-between; gap:18px; }
    .d-queue.has-items { border-color:#DFC47C; background:#FFFDF7; }
    .d-queue-top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
    .d-queue .l { font-size:13.5px; color:var(--ink-2); font-weight:500; }
    .d-queue .v { font-size:36px; font-weight:600; letter-spacing:-.025em; line-height:1.1; margin-top:8px; }
    .d-queue .n { font-size:13px; color:var(--ink-2); margin-top:8px; }
    .d-queue-act { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    .d-strip { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); background:#fff; border:1px solid var(--line); border-radius:var(--r-lg); overflow:hidden; margin-bottom:28px; }
    .d-strip > div { padding:24px 26px; }
    .d-strip > div + div { border-left:1px solid var(--line-soft); }
    .d-strip .l { font-size:13px; color:var(--ink-2); }
    .d-strip .v { font-size:28px; font-weight:600; letter-spacing:-.02em; margin:6px 0 4px; }
    .d-strip .n { font-size:12.5px; color:var(--ink-3); }

    .d-tag { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:var(--r-pill); font-size:12px; font-weight:500; background:#EDF2F0; color:#3B4F4A; white-space:nowrap; }
    .d-tag.ok { background:#E1F2E8; color:var(--pos); }
    .d-tag.warn { background:#FBF1D4; color:var(--warn); }
    .d-tag.bad { background:#FBE4E1; color:var(--neg); }

    @media (max-width:1040px) {
        .d-band { grid-template-columns:minmax(0,1fr); }
    }
    @media (max-width:680px) {
        .d-ledger { grid-template-columns:minmax(0,1fr); }
        .d-focal { padding:22px 22px; }
        .d-focal .v { font-size:28px; }
        .d-subgrid { grid-template-rows:auto; grid-template-columns:1fr 1fr; border-top:1px solid var(--line-soft); }
        .d-cell { padding:18px 20px; }
        .d-cell + .d-cell { border-top:0; border-left:1px solid var(--line-soft); }
        .d-queue { padding:22px 22px; }
        .d-strip { grid-template-columns:minmax(0,1fr); }
        .d-strip > div { padding:18px 20px; }
        .d-strip > div + div { border-left:0; border-top:1px solid var(--line-soft); }
    }
    @media (max-width:440px) {
        .d-subgrid { grid-template-columns:minmax(0,1fr); }
        .d-cell + .d-cell { border-left:0; border-top:1px solid var(--line-soft); }
    }

    .d-grid { display:grid; grid-template-columns:minmax(0,1.75fr) minmax(0,1fr); gap:20px; margin-bottom:28px; align-items:stretch; }
    .d-grid.ratio { grid-template-columns:minmax(0,1.2fr) minmax(0,1fr); }
    .d-stack { display:flex; flex-direction:column; gap:20px; min-width:0; }
    .d-stack > .d-panel:last-child { flex:1; display:flex; flex-direction:column; }
    .d-stack > .d-panel:last-child .d-list { flex:1; display:flex; flex-direction:column; justify-content:space-between; }
    @media (max-width:1040px) { .d-grid, .d-grid.ratio { grid-template-columns:minmax(0,1fr); } }

    .d-panel { background:#fff; border:1px solid var(--line); border-radius:var(--r); overflow:hidden; min-width:0; display:flex; flex-direction:column; }
    .d-ph { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line-soft); display:flex; justify-content:space-between; align-items:baseline; gap:12px; flex-wrap:wrap; }
    .d-ph h2 { margin:0; font-size:15.5px; }
    .d-ph span { font-size:12.5px; color:var(--ink-2); }
    .d-pb { padding:22px 24px; flex:1; display:flex; flex-direction:column; }

    .d-t { width:100%; border-collapse:collapse; font-size:13.5px; }
    .d-t th { font-weight:500; font-size:12.5px; color:var(--ink-2); text-align:left; padding:13px 24px; border-bottom:1px solid var(--line); background:var(--surface); white-space:nowrap; }
    .d-t td { padding:14px 24px; border-bottom:1px solid var(--line-soft); vertical-align:middle; }
    .d-t tbody tr:last-child td { border-bottom:0; }
    .d-t .r { text-align:right; white-space:nowrap; }
    .d-t th.r { text-align:right; }
    .d-t tfoot td { font-weight:600; border-top:1px solid var(--line); border-bottom:0; background:var(--surface); }
    .d-t tfoot th { text-align:left; padding:14px 24px; font-weight:600; font-size:13.5px; color:var(--ink); background:var(--surface); border-top:1px solid var(--line); border-bottom:0; }

    .d-bar { display:block; height:8px; background:#E6ECEA; min-width:64px; border-radius:var(--r-pill); overflow:hidden; }
    .d-bar i { display:block; height:100%; background:var(--accent); border-radius:var(--r-pill); }

    .d-leg { display:flex; gap:18px; font-size:13px; color:var(--ink-2); margin-bottom:18px; }
    .d-leg i { display:inline-block; width:10px; height:10px; margin-right:6px; vertical-align:-1px; border-radius:var(--r-pill); }
    .d-chart { flex:1; display:grid; grid-template-columns:repeat(var(--n),minmax(0,1fr)); gap:20px; min-height:280px; padding-top:10px; }
    .d-col { display:flex; flex-direction:column; min-width:0; }
    .d-bars { flex:1; display:flex; justify-content:center; gap:10px; align-items:flex-end; border-bottom:1px solid var(--line); padding:0 8px; }
    .d-b { flex:1; max-width:46px; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; height:100%; min-width:0; }
    .d-b i { display:block; width:100%; height:var(--h); min-height:4px; border-radius:7px 7px 0 0; transition:filter .12s; }
    .d-b.a i { background:var(--accent); }
    .d-b.b i { background:#768694; }
    .d-b:hover i { filter:brightness(.88); }
    .d-b em { font-style:normal; font-size:12px; font-weight:500; color:var(--ink-2); margin-bottom:6px; white-space:nowrap; }
    .d-lab { text-align:center; font-size:13px; font-weight:500; margin-top:12px; color:var(--ink); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

    .d-list { margin:0; padding:0; list-style:none; }
    .d-list li { padding:15px 24px; border-bottom:1px solid var(--line-soft); font-size:13.5px; }
    .d-list li:last-child { border-bottom:0; }
    .d-list.cols { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); }
    .d-list.cols li:nth-child(odd) { border-right:1px solid var(--line-soft); }
    .d-list.cols li:nth-last-child(-n+2) { border-bottom:0; }
    @media (max-width:700px) { .d-list.cols { grid-template-columns:minmax(0,1fr); } .d-list.cols li:nth-child(odd) { border-right:0; } .d-list.cols li:nth-last-child(2) { border-bottom:1px solid var(--line-soft); } }
    .d-list b { font-weight:600; }
    .d-list small { display:block; color:var(--ink-2); font-size:12.5px; margin-top:4px; }
    ol.d-list { counter-reset:s; }
    ol.d-list li { counter-increment:s; position:relative; padding-left:52px; }
    ol.d-list li::before { content:counter(s); position:absolute; left:22px; top:14px; width:22px; height:22px; border-radius:var(--r-pill); background:#EDF2F0; color:var(--ink-2); font-size:12px; font-weight:600; display:grid; place-items:center; }

    .d-big { font-size:34px; font-weight:600; letter-spacing:-.025em; line-height:1.1; }
    .d-sub { color:var(--ink-2); font-size:13.5px; margin:6px 0 16px; }
    .d-track { height:10px; background:#E6ECEA; border-radius:var(--r-pill); overflow:hidden; }
    .d-track i { display:block; height:100%; background:var(--accent); border-radius:var(--r-pill); }
    .d-track.warn i { background:#B67E00; }
    .d-track.bad i { background:var(--neg); }
    .d-trio { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1px; background:var(--line); border:1px solid var(--line); border-radius:12px; overflow:hidden; margin-top:20px; }
    .d-trio div { background:var(--surface); padding:13px 16px; }
    .d-trio span { display:block; font-size:12px; color:var(--ink-2); }
    .d-trio b { display:block; font-size:14px; margin-top:3px; white-space:nowrap; }

    .d-status { display:flex; justify-content:space-between; align-items:center; gap:18px; flex-wrap:wrap; padding:22px 26px; border:1px solid; border-radius:var(--r-lg); margin-bottom:24px; }
    .d-status-main { display:flex; gap:14px; align-items:flex-start; }
    .d-status.ok { border-color:#B7DFC9; background:#F1F8F4; }
    .d-status.warn { border-color:#E2C378; background:#FFFDF5; }
    .d-status .dot { width:10px; height:10px; border-radius:var(--r-pill); margin-top:6px; flex:none; }
    .d-status.ok .dot { background:var(--pos); }
    .d-status.warn .dot { background:#B67E00; }
    .d-status b { display:block; font-size:15px; }
    .d-status span { display:block; color:var(--ink-2); font-size:13.5px; margin-top:3px; }

    .d-no { display:inline-grid; place-items:center; width:28px; height:28px; border-radius:var(--r-pill); background:#EDF2F0; color:var(--ink-2); font-size:12px; font-weight:600; margin-right:12px; vertical-align:middle; }
    .d-st { display:inline-flex; align-items:center; gap:7px; padding:4px 12px; border-radius:var(--r-pill); font-size:12px; font-weight:500; white-space:nowrap; }
    .d-st::before { content:''; width:6px; height:6px; border-radius:var(--r-pill); background:currentColor; }
    .d-st.ok { background:#E1F2E8; color:var(--pos); }
    .d-st.bad { background:#FBE4E1; color:var(--neg); }
    .d-st.none { background:#EDF2F0; color:#3B4F4A; }
    .d-share { padding:0 0 14px; }
    .d-share:last-child { padding-bottom:0; }
    .d-share .top { display:flex; justify-content:space-between; align-items:baseline; gap:12px; font-size:13.5px; margin-bottom:7px; }
    .d-share .top span:first-child { font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .d-share .top span:last-child { color:var(--ink-2); font-size:12.5px; font-weight:600; white-space:nowrap; }

    @media (max-width:860px) {
        .d-head { margin-bottom:20px; padding-bottom:16px; }
        .d-band, .d-grid, .d-strip { margin-bottom:20px; gap:16px; }
        .d-ph { padding:14px 18px; }
        .d-pb { padding:18px 18px; }
        .d-t th, .d-t td, .d-t tfoot th { padding:12px 16px; }
        .d-list li { padding:13px 18px; }
        ol.d-list li { padding-left:46px; }
        ol.d-list li::before { left:16px; top:12px; }
    }
</style>
