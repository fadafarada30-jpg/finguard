<style>
        /* Arah: dua kolom. Kiri hijau tua FinGuard (sama dengan sidebar) berisi fakta nyata sistem, kanan putih untuk formulir.
           Tidak ada angka atau klaim karangan di panel kiri: isinya hanya hal yang memang dilakukan sistem. */
        :root {
            --deep:#0E2F2A; --deep-edge:#0A2420; --deep-mid:#14423B; --mint:#8FD8C6;
            --accent:#0E6B5C; --accent-hover:#0B5A4D;
            --ink:#10201D; --ink-2:#3F534E; --muted:#566B66; --line:#D5DFDC; --field-line:#7C918B; --wash:#EAF3F0;
            --on-deep:#F2F7F6; --on-deep-2:#C9DCD8;
            --font:'IBM Plex Sans','Segoe UI',system-ui,-apple-system,Roboto,sans-serif;
        }
        * { box-sizing:border-box; }
        html { -webkit-text-size-adjust:100%; }
        body { margin:0; min-height:100vh; font-family:var(--font); font-size:14px; line-height:1.5; color:var(--ink); background:#fff; }
        a[href], button, label { cursor:pointer; }
        button:disabled { cursor:not-allowed; }
        :focus-visible { outline:2px solid var(--accent); outline-offset:2px; }
        .sr-only { position:absolute; width:1px; height:1px; margin:-1px; padding:0; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }

        .split { display:grid; grid-template-columns:minmax(0,1.05fr) minmax(0,1fr); min-height:100vh; }

        /* ---- Panel kiri ---- */
        .side { position:relative; overflow:hidden; color:var(--on-deep); padding:44px 56px; display:flex; flex-direction:column;
                background:radial-gradient(ellipse at 20% 0%, var(--deep-mid) 0%, var(--deep) 52%, var(--deep-edge) 100%); }
        .side::before { content:''; position:absolute; right:-200px; top:28%; width:520px; height:520px; border-radius:50%;
                        border:1px solid rgba(255,255,255,.09); box-shadow:0 0 0 90px rgba(255,255,255,.018), 0 0 0 180px rgba(255,255,255,.012); pointer-events:none; }
        .side > * { position:relative; }
        .brand { display:flex; align-items:center; gap:12px; }
        .brand-mark { width:44px; height:44px; border-radius:12px; display:grid; place-items:center; background:linear-gradient(135deg,#1C8F7A,#0E6B5C); box-shadow:0 6px 16px rgba(0,0,0,.28); }
        .brand-mark svg { width:24px; height:24px; color:#fff; }
        .brand-name { font-size:20px; font-weight:600; letter-spacing:-.01em; line-height:1.1; }
        .brand-sub { font-size:11px; letter-spacing:.16em; text-transform:uppercase; color:var(--on-deep-2); margin-top:3px; }
        .side-body { margin-top:auto; padding:48px 0 28px; }
        .pill { display:inline-flex; align-items:center; gap:8px; padding:5px 12px; border:1px solid rgba(255,255,255,.22); border-radius:999px; font-size:12px; color:var(--on-deep-2); background:rgba(255,255,255,.05); }
        .pill::before { content:''; width:7px; height:7px; border-radius:50%; background:var(--mint); }
        .side h2 { margin:22px 0 0; font-weight:500; font-size:clamp(34px,4.1vw,56px); line-height:1.06; letter-spacing:-.02em; }
        .side h2 span { display:block; color:var(--mint); }
        .side .lead { margin:20px 0 0; max-width:44ch; font-size:16px; color:var(--on-deep-2); }
        .facts { list-style:none; margin:26px 0 0; padding:0; max-width:46ch; border:1px solid rgba(255,255,255,.14); border-radius:14px; background:rgba(255,255,255,.05); }
        .facts li { padding:13px 18px; color:var(--on-deep-2); display:grid; grid-template-columns:10px 1fr; gap:0 12px; align-items:start; }
        .facts li + li { border-top:1px solid rgba(255,255,255,.12); }
        .facts li::before { content:''; width:7px; height:7px; border-radius:50%; background:var(--mint); margin-top:8px; }
        .facts b { color:var(--on-deep); font-weight:500; }
        .side-foot { display:flex; align-items:center; gap:10px; font-size:13px; color:var(--on-deep-2); }
        .side-foot svg { width:18px; height:18px; flex:none; color:var(--mint); }

        /* ---- Panel kanan ---- */
        .pane { display:grid; place-items:center; padding:40px 32px; background:#fff; }
        .lg { width:100%; max-width:440px; }
        .eyebrow { margin:0; font-size:12px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--accent); }
        .lg h1 { margin:12px 0 0; font-size:34px; font-weight:500; letter-spacing:-.015em; line-height:1.15; }
        .lg .sub { margin:12px 0 0; color:var(--muted); font-size:14.5px; }

        .alert { border:1px solid #D98B82; background:#FBECEA; color:#7A1F17; border-radius:8px; padding:10px 14px; margin:18px 0 0; font-size:13.5px; }
        .alert.ok { border-color:#7FBFA9; background:#E6F3EE; color:#0B4A3E; }


        label.lbl { display:block; font-size:13.5px; font-weight:500; margin:22px 0 7px; color:var(--ink); }
        .field { position:relative; }
        .field input { width:100%; min-height:48px; padding:11px 14px; border:1px solid var(--field-line); border-radius:10px; background:#fff; color:var(--ink); font:inherit; font-size:15px; transition:border-color .15s, box-shadow .15s; }
        .field input::placeholder { color:#5F736E; opacity:1; }
        .field input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(14,107,92,.2); }
        .field.has-btn input { padding-right:92px; }
        .show { position:absolute; right:6px; top:50%; transform:translateY(-50%); min-height:36px; padding:0 12px; background:transparent; border:0; border-radius:8px; color:var(--accent); font:inherit; font-size:13.5px; font-weight:600; }
        .show:hover { background:var(--wash); }
        .hint { margin:7px 0 0; font-size:12.5px; color:var(--muted); }
        .row-end { display:flex; justify-content:flex-end; margin-top:12px; }
        .link { display:inline-flex; align-items:center; min-height:36px; padding:0 4px; margin-right:-4px; color:var(--accent); font-size:13.5px; font-weight:600; text-decoration:none; }
        .link:hover { text-decoration:underline; text-underline-offset:3px; }

        .go { position:relative; overflow:hidden; width:100%; min-height:50px; margin-top:22px; padding:12px 18px; border:0; border-radius:10px; background:var(--accent); color:#fff; font:inherit; font-size:15px; font-weight:600;
              display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:0 8px 18px rgba(14,107,92,.28); transition:background .15s, transform .1s, box-shadow .15s; }
        .go svg { width:18px; height:18px; transition:transform .15s; }
        .go:hover { background:var(--accent-hover); box-shadow:0 10px 22px rgba(14,107,92,.34); }
        .go:hover svg { transform:translateX(3px); }
        .go:active { transform:translateY(1px); }
        .go[disabled] { opacity:.85; box-shadow:none; }
        .go[disabled] svg { display:none; }
        .go[disabled]::after { content:''; position:absolute; inset:auto 0 0 0; height:3px; background:var(--mint); animation:load .9s linear infinite; }
        .help { margin:18px 0 0; text-align:center; font-size:13px; color:var(--muted); }
        .back { display:inline-flex; align-items:center; min-height:36px; margin-top:14px; font-size:13.5px; font-weight:600; color:var(--accent); text-decoration:none; }
        .back:hover { text-decoration:underline; text-underline-offset:3px; }

        /* Gerak: panel dan formulir muncul sekali, galat meluncur masuk, guncang bila gagal, garis progres saat memeriksa. */
        @keyframes up { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:none; } }
        @keyframes drop { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }
        @keyframes load { from { transform:translateX(-100%); } to { transform:translateX(100%); } }
        @keyframes shake { 25% { transform:translateX(-5px); } 75% { transform:translateX(5px); } }
        .brand, .pill, .side h2, .side .lead, .facts, .side-foot { animation:up .45s ease-out both; }
        .pill { animation-delay:.08s; } .side h2 { animation-delay:.14s; } .side .lead { animation-delay:.2s; } .facts { animation-delay:.26s; } .side-foot { animation-delay:.32s; }
        .lg { animation:up .45s ease-out .12s both; }
        .lg.shake { animation:up .45s ease-out .12s both, shake .3s .55s 1; }
        .alert { animation:drop .22s ease-out both; }

        @media (max-width:900px) {
            .split { grid-template-columns:minmax(0,1fr); }
            .side { padding:22px 20px; }
            .side-body, .side-foot { display:none; }
            .pane { padding:28px 20px 40px; place-items:start center; }
            .lg h1 { font-size:28px; }
        }
        @media (max-width:520px) {
            .field input { font-size:16px; }
        }
        @media (prefers-reduced-motion:reduce) { * { animation:none !important; transition:none !important; } }
    </style>
