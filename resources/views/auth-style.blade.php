<style>
        :root {
            --ground:#F4F6F4; --deep:#0E2F2A; --deep-edge:#09211D; --deep-2:#153E38; --deep-line:#24544C; --mint:#8FD8C6;
            --accent:#0E6B5C; --accent-hover:#0B5A4D; --accent-active:#084A3F;
            --ink:#10201D; --ink-2:#445652; --muted:#5A6D68; --line:#DCE3E1; --field-line:#8DA09B; --wash:#EAF3F0;
            --on-deep:#F2F7F6; --on-deep-2:#C9DCD8;
            --r-xl:24px; --r:16px; --r-sm:10px; --r-pill:999px;
            --font:'IBM Plex Sans','Segoe UI',system-ui,-apple-system,Roboto,sans-serif;
        }
        * { box-sizing:border-box; }
        html { -webkit-text-size-adjust:100%; }
        body { margin:0; min-height:100vh; font-family:var(--font); font-size:14px; line-height:1.55; color:var(--ink); background:var(--ground); }
        a[href], button, label { cursor:pointer; }
        button:disabled { cursor:not-allowed; }
        :focus-visible { outline:2px solid var(--accent); outline-offset:2px; }
        .sr-only { position:absolute; width:1px; height:1px; margin:-1px; padding:0; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }

        .split { display:grid; grid-template-columns:minmax(0,1.02fr) minmax(0,1fr); gap:16px; min-height:100vh; padding:16px; }

        .side { color:var(--on-deep); padding:48px 52px; display:flex; flex-direction:column; background:var(--deep); border-radius:var(--r-xl); border:1px solid var(--deep-edge); }
        .brand { display:flex; align-items:center; gap:13px; }
        .brand-mark { width:42px; height:42px; border-radius:12px; display:grid; place-items:center; background:#15584C; border:1px solid #2A7467; }
        .brand-mark svg { width:22px; height:22px; color:#fff; }
        .brand-name { font-size:20px; font-weight:600; letter-spacing:-.015em; line-height:1.15; }
        .brand-sub { font-size:12.5px; color:var(--on-deep-2); margin-top:2px; }
        .side-body { margin-top:auto; padding:52px 0 36px; }
        .side h2 { margin:0; font-weight:500; font-size:clamp(32px,3.6vw,46px); line-height:1.1; letter-spacing:-.02em; }
        .side h2 span { display:block; color:var(--mint); margin-top:4px; }
        .side .lead { margin:20px 0 0; max-width:44ch; font-size:15.5px; color:var(--on-deep-2); }
        .facts { list-style:none; margin:30px 0 0; padding:0; max-width:46ch; border:1px solid var(--deep-line); border-radius:var(--r); background:var(--deep-2); overflow:hidden; }
        .facts li { padding:16px 20px; color:var(--on-deep-2); font-size:13.5px; }
        .facts li + li { border-top:1px solid var(--deep-line); }
        .facts b { color:var(--on-deep); font-weight:600; }
        .side-foot { display:flex; align-items:center; gap:11px; font-size:13px; color:var(--on-deep-2); padding-top:20px; border-top:1px solid var(--deep-line); }
        .side-foot svg { width:18px; height:18px; flex:none; color:var(--mint); }

        .pane { display:grid; place-items:center; padding:48px 40px; background:#fff; border-radius:var(--r-xl); border:1px solid var(--line); }
        .lg { width:100%; max-width:410px; }
        .notice-tag { display:inline-block; margin:0 0 14px; padding:5px 13px; border-radius:var(--r-pill); background:#FBF1D4; color:#7A5200; font-size:12.5px; font-weight:500; }
        .lg h1 { margin:0; font-size:30px; font-weight:600; letter-spacing:-.02em; line-height:1.18; }
        .lg .sub { margin:10px 0 0; color:var(--muted); font-size:14.5px; }

        .alert { border:1px solid #D98B82; background:#FBECEA; color:#7A1F17; border-radius:12px; padding:12px 16px; margin:22px 0 0; font-size:13.5px; }
        .alert.ok { border-color:#7FBFA9; background:#E6F3EE; color:#0B4A3E; }

        label.lbl { display:block; font-size:13.5px; font-weight:500; margin:24px 0 8px; color:var(--ink); }
        .field { position:relative; }
        .field input { width:100%; min-height:48px; padding:11px 15px; border:1px solid var(--field-line); border-radius:var(--r-sm); background:#fff; color:var(--ink); font:inherit; font-size:15px; transition:border-color .12s; }
        .field input:hover { border-color:#4B635E; }
        .field input::placeholder { color:#5F736E; opacity:1; }
        .field input:focus { border-color:var(--accent); outline:2px solid var(--accent); outline-offset:1px; }
        .field.has-btn input { padding-right:96px; }
        .show { position:absolute; right:6px; top:50%; transform:translateY(-50%); min-height:36px; padding:0 12px; background:transparent; border:0; border-radius:var(--r-pill); color:var(--accent); font:inherit; font-size:13.5px; font-weight:600; }
        .show:hover { background:var(--wash); }
        .hint { margin:8px 0 0; font-size:12.5px; color:var(--muted); }
        .row-end { display:flex; justify-content:flex-end; margin-top:12px; }
        .link { display:inline-flex; align-items:center; min-height:36px; padding:0 4px; margin-right:-4px; color:var(--accent); font-size:13.5px; font-weight:600; text-decoration:none; }
        .link:hover { text-decoration:underline; text-underline-offset:3px; }

        .go { position:relative; overflow:hidden; width:100%; min-height:50px; margin-top:26px; padding:13px 22px; border:0; border-radius:var(--r-pill); background:var(--accent); color:#fff; font:inherit; font-size:15px; font-weight:600;
              display:flex; align-items:center; justify-content:center; gap:8px; transition:background .12s; }
        .go:hover { background:var(--accent-hover); }
        .go:active { background:var(--accent-active); }
        .go[disabled] { opacity:.85; }
        .go[disabled]::after { content:''; position:absolute; inset:auto 0 0 0; height:3px; background:var(--mint); animation:load .9s linear infinite; }
        .help { margin:22px 0 0; text-align:center; font-size:13px; color:var(--muted); }
        .back { display:inline-flex; align-items:center; min-height:38px; margin-top:18px; font-size:13.5px; font-weight:600; color:var(--accent); text-decoration:none; }
        .back:hover { text-decoration:underline; text-underline-offset:3px; }

        @keyframes load { from { transform:translateX(-100%); } to { transform:translateX(100%); } }
        @keyframes shake { 25% { transform:translateX(-4px); } 75% { transform:translateX(4px); } }
        .lg.shake { animation:shake .26s ease-out 1; }

        @media (max-width:900px) {
            .split { grid-template-columns:minmax(0,1fr); padding:12px; gap:12px; }
            .side { padding:20px 22px; border-radius:18px; }
            .side-body, .side-foot { display:none; }
            .pane { padding:32px 22px 40px; place-items:start center; border-radius:18px; }
            .lg h1 { font-size:26px; }
        }
        @media (max-width:520px) {
            .field input { font-size:16px; }
        }
        @media (prefers-reduced-motion:reduce) { * { animation:none !important; transition:none !important; } }
    </style>
