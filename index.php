<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WIZARDING ARCHIVES</title>
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link href="https://googleapis.com" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #09090a; --bg-card: #101012; --border-subtle: rgba(220, 225, 235, 0.14);
            --accent: #cfd4dc; --text-main: #eaedf2; --text-muted: #7a7f89;
            --chrome-grad: linear-gradient(180deg, #ffffff 0%, #c5cad3 16%, #6d727c 36%, #141518 48%, #2c2f36 51%, #d6dce5 63%, #fffdf2 70%, #666b75 85%, #cfd5df 100%);
        }
        [data-house="gryffindor"] {
            --accent: #d9b15f; --border-subtle: rgba(185, 65, 65, 0.36);
            --chrome-grad: linear-gradient(180deg, #fff8dc 0%, #e6c36a 18%, #8f6b22 36%, #1c1508 48%, #3d2e10 51%, #ebd07a 63%, #fffbe6 70%, #82611d 85%, #dfc06c 100%);
        }
        [data-house="slytherin"] { --accent: #68a684; --border-subtle: rgba(104, 166, 132, 0.28); }
        [data-house="ravenclaw"] { --accent: #7395c9; --border-subtle: rgba(115, 149, 201, 0.28); }
        [data-house="hufflepuff"] {
            --accent: #d4b26a; --border-subtle: rgba(212, 178, 106, 0.28);
            --chrome-grad: linear-gradient(180deg, #fff9e2 0%, #dec078 18%, #856d34 36%, #19150b 48%, #362c16 51%, #e6cb88 63%, #fffdf0 70%, #7a632e 85%, #d9bc75 100%);
        }
        * { box-sizing: border-box; -webkit-user-select: none; user-select: none; }
        body {
            background-color: var(--bg-dark); color: var(--text-main); margin: 0;
            font-family: 'Montserrat', 'Noto Serif JP', sans-serif; line-height: 1.75; overflow-x: hidden;
        }
        .torch-text {
            background-image: radial-gradient(ellipse calc(var(--torch-r, 105px) * 0.65) calc(var(--torch-r, 105px) * 1.4) at var(--torch-x, -500px) calc(var(--torch-y, -500px) - 18px), #ffffff 0%, #fff1b8 32%, #d6c89e 62%, var(--base-color, #adb4c0) 100%);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        header {
            position: sticky; top: 0; z-index: 100; background: rgba(9, 9, 10, 0.88);
            backdrop-filter: blur(14px); border-bottom: 1px solid var(--border-subtle);
            padding: 16px 32px; display: flex; justify-content: space-between; align-items: center;
        }
        .brand-mark { font-size: 11px; font-weight: 600; letter-spacing: 0.28em; color: var(--accent); }
        .header-right { display: flex; align-items: center; gap: 28px; position: relative; }
        nav { display: flex; gap: 20px; }
        nav a { color: var(--text-muted); text-decoration: none; font-size: 11px; letter-spacing: 0.14em; }
        nav a:hover { color: #fff; }
        .settings-btn {
            background: transparent; border: 1px solid var(--border-subtle); color: var(--accent);
            width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 13px;
        }
        .settings-panel {
            position: absolute; top: 44px; right: 0; width: 230px; background: rgba(14, 14, 16, 0.97);
            backdrop-filter: blur(16px); border: 1px solid var(--border-subtle); padding: 18px;
            opacity: 0; visibility: hidden; transform: translateY(-8px); transition: all 0.3s ease;
        }
        .settings-panel.open { opacity: 1; visibility: visible; transform: translateY(0); }
        .settings-label { font-size: 9px; letter-spacing: 0.24em; color: var(--text-muted); display: block; margin-bottom: 8px; }
        .lang-switch { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 16px; }
        .lang-btn { background: transparent; border: 1px solid var(--border-subtle); color: var(--text-muted); padding: 6px 0; font-size: 10px; cursor: pointer; }
        .lang-btn.active { background: var(--accent); color: #09090a; border-color: var(--accent); font-weight: 600; }
        .house-switch { display: flex; gap: 8px; margin-bottom: 16px; }
        .house-btn { width: 24px; height: 24px; border: 1px solid rgba(255,255,255,0.2); cursor: pointer; padding: 0; transition: transform 0.2s ease; }
        .house-btn.active { transform: scale(1.18); border-color: #fff; }
        .hero-header {
            padding: 44px 32px; max-width: 1200px; margin: 0 auto; border-bottom: 1px solid var(--border-subtle);
            display: grid; grid-template-columns: 220px 1fr; align-items: center; gap: 40px;
        }
        .hero-visual { width: 100%; height: 175px; border: 1px solid var(--border-subtle); background: #09090a; overflow: hidden; }
        .hero-visual svg { width: 100%; height: 100%; display: block; }
        .hero-text-box { min-width: 0; }
        .eyebrow { font-size: 11px; letter-spacing: 0.25em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px; }
        .chrome-text {
            font-family: 'Cormorant Garamond', serif; font-style: italic; font-weight: 700; display: inline-block; padding: 0.05em 0.25em 0.18em 0.05em;
            background-image: radial-gradient(ellipse calc(var(--torch-r, 110px) * 0.65) calc(var(--torch-r, 110px) * 1.4) at var(--torch-x, -500px) calc(var(--torch-y, -500px) - 18px), rgba(255, 242, 175, 0.85) 0%, rgba(245, 215, 130, 0.3) 45%, transparent 75%),
                              linear-gradient(118deg, transparent 22%, rgba(255, 248, 210, 0.28) 38%, rgba(255, 255, 255, 0.95) 42%, rgba(255, 244, 195, 0.25) 46%, transparent 62%), var(--chrome-grad);
            background-attachment: scroll, fixed, fixed; background-size: auto, 100vw 85vh, 100vw 85vh;
            -webkit-background-clip: text; background-clip: text; color: transparent;
            filter: drop-shadow(var(--shadow-x, 0px) var(--shadow-y, 6px) 8px rgba(0, 0, 0, 0.95));
        }
        h1.chrome-text { font-size: clamp(40px, 5.5vw, 76px); line-height: 1.2; margin: 0 0 6px 0; }
        .hero-subtitle { font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: clamp(18px, 2vw, 22px); color: var(--accent); margin: 0; }
        main { max-width: 1200px; margin: 0 auto; padding: 64px 32px 96px 32px; }
        .section-header { display: flex; flex-wrap: wrap; align-items: baseline; gap: 16px; margin-bottom: 28px; }
        .section-num { font-size: 11px; letter-spacing: 0.25em; color: var(--accent); font-weight: 600; }
        .section-title { font-family: 'Noto Serif JP', serif; font-size: 26px; font-weight: 500; margin: 0; --base-color: #eaedf2; }
        .spec-table { border-top: 1px solid var(--border-subtle); margin-bottom: 88px; }
        .spec-row { display: flex; justify-content: space-between; align-items: center; padding: 22px 20px; border-bottom: 1px solid var(--border-subtle); cursor: pointer; transition: all 0.3s ease; gap: 20px; }
        .spec-row:hover { background-color: rgba(255, 255, 255, 0.03); padding-left: 28px; }
        .spec-left { display: flex; align-items: baseline; gap: 24px; flex-wrap: wrap; }
        .spec-code { font-size: 11px; letter-spacing: 0.2em; color: var(--accent); }
        .spec-summary { font-family: 'Noto Serif JP', serif; font-size: 15px; --base-color: #e2e6ee; }
        .spec-arrow { font-size: 11px; letter-spacing: 0.2em; color: var(--text-muted); white-space: nowrap; }
        .lore-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px; background-color: var(--border-subtle); border: 1px solid var(--border-subtle); margin-bottom: 88px; }
        .lore-card { background-color: var(--bg-card); padding: 30px 26px; cursor: pointer; transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.35s ease; display: flex; flex-direction: column; justify-content: space-between; }
        .lore-card:hover { background-color: #151518; transform: translateY(-3px); }
        .card-tag { font-size: 10px; letter-spacing: 0.22em; color: var(--accent); margin-bottom: 12px; display: block; }
        .lore-card h3 { font-family: 'Noto Serif JP', serif; font-size: 15px; font-weight: 500; margin: 0 0 16px 0; line-height: 1.6; --base-color: #ffffff; }
        .card-more { font-size: 10px; letter-spacing: 0.25em; color: var(--text-muted); transition: transform 0.3s ease; display: inline-block; }
        .lore-card:hover .card-more { transform: translateX(4px); }
        .modal-overlay { position: fixed; inset: 0; z-index: 999; background: rgba(7, 7, 8, 0.97); backdrop-filter: blur(20px); display: grid; grid-template-columns: 0.65fr 1.35fr; opacity: 0; visibility: hidden; transition: opacity 0.4s ease; }
        .modal-overlay.open { opacity: 1; visibility: visible; }
        .modal-visual { display: flex; align-items: center; justify-content: center; background: radial-gradient(circle at center, #14151a 0%, #070708 75%); border-right: 1px solid var(--border-subtle); padding: 36px; }
        .modal-visual svg { width: 100%; max-width: 240px; height: auto; }
        .modal-body { padding: 72px 72px 56px 72px; display: flex; flex-direction: column; justify-content: center; overflow-y: auto; }
        .modal-close { position: fixed; top: 28px; right: 36px; z-index: 1001; background: transparent; border: 1px solid var(--border-subtle); color: var(--accent); width: 42px; height: 42px; font-size: 18px; cursor: pointer; }
        .modal-tag { font-size: 11px; letter-spacing: 0.28em; color: var(--accent); margin-bottom: 14px; }
        .modal-title { font-family: 'Noto Serif JP', serif; font-size: clamp(22px, 2.8vw, 32px); font-weight: 500; margin: 0 0 24px 0; line-height: 1.45; --base-color: #ffffff; }
        .modal-desc { font-size: 15px; font-weight: 400; line-height: 2.1; letter-spacing: 0.03em; margin: 0 0 40px 0; --base-color: #aeb5c0; }
        .modal-nav { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-subtle); padding-top: 20px; }
        .modal-nav-btn { background: transparent; border: 1px solid var(--border-subtle); color: var(--accent); padding: 10px 20px; font-size: 11px; letter-spacing: 0.22em; cursor: pointer; transition: all 0.3s ease; }
        .modal-nav-btn:hover { background: rgba(255,255,255,0.06); border-color: #fff; color: #fff; }
        .modal-nav-btn:disabled { opacity: 0.22; cursor: default; pointer-events: none; }
        .modal-counter { font-size: 11px; letter-spacing: 0.25em; color: var(--text-muted); }
        .modal-fade { transition: opacity 0.26s ease, transform 0.26s cubic-bezier(0.16, 1, 0.3, 1); }
        .modal-fade.switching { opacity: 0; transform: translateX(var(--slide-dir, 10px)); }
        body.marauder-mode {
            --bg-dark: #e2d6bc; --bg-card: rgba(226, 214, 188, 0.85); --border-subtle: rgba(42, 24, 10, 0.32);
            --accent: #422410; --text-main: #170d06; --text-muted: #4a321d; background-color: #e2d6bc;
            background-image: radial-gradient(circle at 50% 35%, rgba(255, 250, 238, 0.55) 0%, rgba(176, 152, 112, 0.45) 100%), repeating-linear-gradient(0deg, rgba(45,25,10,0.025) 0px, rgba(45,25,10,0.025) 1px, transparent 1px, transparent 3px);
        }
        body.marauder-mode header { background: rgba(226, 214, 188, 0.92); }
        body.marauder-mode nav a:hover { color: #170d06; }
        body.marauder-mode .settings-panel { background: rgba(235, 225, 202, 0.98); box-shadow: 0 12px 30px rgba(35, 20, 8, 0.22); }
        body.marauder-mode .lang-btn.active { background: #2b1608; color: #f5ebd6; border-color: #2b1608; }
        body.marauder-mode .chrome-text, body.marauder-mode .torch-text { background-image: none !important; -webkit-background-clip: border-box !important; background-clip: border-box !important; color: #1f1108 !important; filter: none !important; }
        body.marauder-mode .spec-row:hover { background-color: rgba(66, 36, 16, 0.07); }
        body.marauder-mode .lore-card:hover { background-color: rgba(238, 228, 206, 0.95); box-shadow: inset 0 0 0 1px rgba(66, 36, 16, 0.45); }
        body.marauder-mode .hero-visual { background: rgba(210, 193, 158, 0.45); }
        body.marauder-mode .hero-visual rect[fill="#09090a"], body.marauder-mode .hero-visual rect[fill="#060608"] { fill: transparent !important; }
        body.marauder-mode .hero-visual rect[fill="url(#moonGlow)"], body.marauder-mode .hero-visual ellipse[fill="url(#windowGlow)"] { display: none; }
        body.marauder-mode .hero-visual path[fill="#0d0e11"] { fill: rgba(66, 36, 16, 0.08) !important; }
        body.marauder-mode .hero-visual g[fill="#13151a"] { fill: rgba(66, 36, 16, 0.14) !important; stroke: #2b1608 !important; }
        body.marauder-mode .hero-visual circle { fill: none !important; stroke: #422410 !important; }
        body.marauder-mode .hero-visual g[fill="#fff5cc"] { fill: #5e3214 !important; }
        body.marauder-mode .modal-overlay { background: rgba(226, 214, 188, 0.98); }
        body.marauder-mode .modal-visual { background: radial-gradient(circle at center, rgba(245, 238, 220, 0.65) 0%, rgba(196, 178, 142, 0.45) 100%); }
        body.marauder-mode .modal-visual svg [stroke] { stroke: #2b1608 !important; }
        body.marauder-mode .modal-visual svg [fill="#fff0c2"], body.marauder-mode .modal-visual svg [fill="#fff5cc"] { fill: #5e3214 !important; }
        body.marauder-mode .modal-visual svg [fill="#09090a"], body.marauder-mode .modal-visual svg [fill="#101012"] { fill: #dfd2b5 !important; }
        body.marauder-mode .modal-nav-btn:hover { background: rgba(66, 36, 16, 0.1); border-color: #170d06; color: #170d06; }
        .ink-footprint { position: absolute; width: 13px; height: 26px; pointer-events: none; z-index: 95; transform-origin: center center; animation: inkBleed 1.1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes inkBleed {
            0% { opacity: 0; filter: blur(2px); transform: translate(-50%, -50%) rotate(var(--rot)) scale(0.8); }
            20% { opacity: 0.85; filter: blur(0.2px); transform: translate(-50%, -50%) rotate(var(--rot)) scale(1.02); }
            70% { opacity: 0.5; filter: blur(0.5px); transform: translate(-50%, -50%) rotate(var(--rot)) scale(1.05); }
            100% { opacity: 0; filter: blur(2px); transform: translate(-50%, -50%) rotate(var(--rot)) scale(1.1); }
        }
        .back-to-top { position: fixed; bottom: 28px; right: 32px; z-index: 90; background: rgba(14, 14, 16, 0.92); backdrop-filter: blur(12px); border: 1px solid var(--border-subtle); color: var(--accent); padding: 10px 16px; font-family: 'Montserrat', sans-serif; font-size: 10px; letter-spacing: 0.24em; cursor: pointer; opacity: 0; visibility: hidden; transform: translateY(10px); transition: all 0.35s ease; }
        .back-to-top.visible { opacity: 1; visibility: visible; transform: translateY(0); }
        .back-to-top:hover { border-color: #fff; color: #fff; background: rgba(255, 255, 255, 0.06); }
        body.marauder-mode .back-to-top { background: rgba(235, 225, 202, 0.95); color: #2b1608; border-color: rgba(42, 24, 10, 0.38); }
        body.marauder-mode .back-to-top:hover { background: rgba(66, 36, 16, 0.12); border-color: #170d06; color: #170d06; }
        .just-viewed { animation: locatePulse 1.1s ease-out; }
        @keyframes locatePulse { 0% { background-color: rgba(255, 245, 200, 0.14); } 100% { background-color: transparent; } }
        body.marauder-mode .just-viewed { animation: locatePulseMap 1.1s ease-out; }
        @keyframes locatePulseMap { 0% { background-color: rgba(66, 36, 16, 0.18); } 100% { background-color: transparent; } }
        footer { max-width: 1200px; margin: 0 auto; padding: 28px 32px 48px 32px; border-top: 1px solid var(--border-subtle); font-size: 10px; letter-spacing: 0.16em; color: var(--text-muted); text-align: center; }
        @media (max-width: 960px) { .lore-grid { grid-template-columns: repeat(2, 1fr); } nav { display: none; } }
        @media (max-width: 720px) {
            .hero-header, .modal-overlay { grid-template-columns: 1fr; } .modal-overlay { grid-template-rows: 26vh 1fr; }
            .modal-visual { border-right: none; border-bottom: 1px solid var(--border-subtle); padding: 16px; }
            .modal-visual svg { max-width: 140px; } .modal-body { padding: 28px 24px; justify-content: flex-start; }
            .lore-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <div class="brand-mark">WIZARDING ARCHIVES // NO. 01</div>
        <div class="header-right">
            <nav>
                <a href="#lore" data-ja="01. 知られざる法則" data-en="01. Hidden Laws">01. 知られざる法則</a>
                <a href="#story" data-ja="02. 物語の裏側" data-en="02. Story Secrets">02. 物語の裏側</a>
                <a href="#legal" data-ja="03. 魔法界の法律" data-en="03. Wizarding Law">03. 魔法界の法律</a>
                <a href="#beasts" data-ja="04. 魔法生物" data-en="04. Magical Beasts">04. 魔法生物</a>
                <a href="#secrets" data-ja="05. 撮影秘話" data-en="05. Behind the Scenes">05. 撮影秘話</a>
            </nav>
            <button class="settings-btn" id="settingsToggle" aria-label="Settings">&#9881;</button>
            <div class="settings-panel" id="settingsPanel">
                <span class="settings-label">LANGUAGE / 言語</span>
                <div class="lang-switch">
                    <button class="lang-btn active" data-lang="ja">日本語</button>
                    <button class="lang-btn" data-lang="en">ENGLISH</button>
                </div>
                <span class="settings-label">HOUSE ACCENT / 寮カラー</span>
                <div class="house-switch">
                    <button class="house-btn active" data-house="silver" style="background:#cfd4dc;" title="Silver"></button>
                    <button class="house-btn" data-house="gryffindor" style="background:#9e2a2b;" title="Gryffindor"></button>
                    <button class="house-btn" data-house="slytherin" style="background:#2d6a4f;" title="Slytherin"></button>
                    <button class="house-btn" data-house="ravenclaw" style="background:#2b4c7e;" title="Ravenclaw"></button>
                    <button class="house-btn" data-house="hufflepuff" style="background:#b5892e;" title="Hufflepuff"></button>
                </div>
                <span class="settings-label">MARAUDER'S MAP / 忍びの地図</span>
                <button class="lang-btn" id="marauderToggle" style="width:100%;">OFF &mdash; PARCHMENT</button>
            </div>
        </div>
    </header>
    <section class="hero-header">
        <div class="hero-visual">
            <svg viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <radialGradient id="moonGlow" cx="72%" cy="26%" r="48%"><stop offset="0%" stop-color="#fffbe6" stop-opacity="0.95"/><stop offset="22%" stop-color="#cfd4dc" stop-opacity="0.32"/><stop offset="100%" stop-color="#09090a" stop-opacity="0"/></radialGradient>
                    <radialGradient id="windowGlow" cx="50%" cy="50%" r="50%"><stop offset="0%" stop-color="#fff6cc" stop-opacity="0.65"/><stop offset="100%" stop-color="#09090a" stop-opacity="0"/></radialGradient>
                </defs>
                <rect width="400" height="300" fill="#09090a"/><rect width="400" height="300" fill="url(#moonGlow)"/>
                <circle cx="288" cy="78" r="22" fill="#f7f4e6" opacity="0.9"/><circle cx="288" cy="78" r="28" fill="none" stroke="rgba(255,251,230,0.18)" stroke-width="0.8"/>
                <path d="M0 245 L0 205 L65 175 L125 190 L190 155 L265 182 L335 162 L400 198 L400 245 Z" fill="#0d0e11"/>
                <g fill="#13151a" stroke="rgba(207,212,220,0.32)" stroke-width="0.85">
                    <polygon points="185,48 171,122 199,122"/><rect x="173" y="122" width="24" height="123"/><polygon points="164,82 157,128 171,128"/><rect x="158" y="128" width="12" height="117"/>
                    <polygon points="116,90 105,145 127,145"/><rect x="107" y="145" width="18" height="100"/><line x1="125" y1="168" x2="158" y2="168" stroke-width="1.2"/>
                    <polygon points="248,80 235,140 261,140"/><rect x="237" y="140" width="22" height="105"/><path d="M272 152 A14 14 0 0 1 300 152 Z"/><rect x="272" y="152" width="28" height="93"/>
                    <polygon points="142,158 185,138 228,158"/><rect x="142" y="158" width="86" height="87"/>
                </g>
                <ellipse cx="185" cy="182" rx="48" ry="26" fill="url(#windowGlow)"/>
                <g fill="#fff5cc"><rect x="183" y="132" width="3" height="9" rx="1"/><rect x="163" y="138" width="2" height="7" rx="1"/><rect x="115" y="156" width="2.5" height="8" rx="1"/><rect x="246" y="150" width="3" height="9" rx="1"/><rect x="284" y="164" width="3" height="8" rx="1"/><rect x="154" y="172" width="3.5" height="13" rx="1.5"/><rect x="167" y="172" width="3.5" height="13" rx="1.5"/><rect x="180" y="172" width="3.5" height="13" rx="1.5"/><rect x="193" y="172" width="3.5" height="13" rx="1.5"/><rect x="206" y="172" width="3.5" height="13" rx="1.5"/><rect x="217" y="172" width="3.5" height="13" rx="1.5"/></g>
                <rect x="0" y="245" width="400" height="55" fill="#060608"/><line x1="0" y1="245" x2="400" y2="245" stroke="rgba(207,212,220,0.22)" stroke-width="0.8"/>
                <g fill="#fff5cc" opacity="0.24"><ellipse cx="288" cy="258" rx="22" ry="1.8"/><ellipse cx="185" cy="260" rx="34" ry="1.8"/><ellipse cx="248" cy="264" rx="12" ry="1.2"/></g>
            </svg>
        </div>
        <div class="hero-text-box"><div class="eyebrow">Confidential Dossier &mdash; Architecture of Magic</div><h1 class="chrome-text">Harry Potter</h1><p class="hero-subtitle">Welcome to the Wizarding World</p></div>
    </section>
    <main>
        <div class="section-header" id="lore"><span class="section-num">01 / HIDDEN LAWS</span><h2 class="section-title torch-text" data-ja="知られざる魔法界の法則" data-en="Hidden Laws of Magic">知られざる魔法界の法則</h2></div>
        <div class="spec-table">
            <div class="spec-row" data-id="wand"><div class="spec-left"><span class="spec-code">01 // WAND CORE</span><span class="spec-summary torch-text" data-ja="杖の芯に宿る3種の特性と相性" data-en="Three Wand Core Types &amp; Compatibility">杖の芯に宿る3種の特性と相性</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="portrait"><div class="spec-left"><span class="spec-code">02 // PORTRAITS</span><span class="spec-summary torch-text" data-ja="動く肖像画に魂は宿っているのか" data-en="Whether Souls Inhabit Moving Portraits">動く肖像画に魂は宿っているのか</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="platform"><div class="spec-left"><span class="spec-code">03 // PLATFORM 9 &frac34;</span><span class="spec-summary torch-text" data-ja="キングズ・クロス駅に隠された別の番線" data-en="Hidden Platforms at King's Cross">キングズ・クロス駅に隠された別の番線</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="dementor"><div class="spec-left"><span class="spec-code">04 // DEMENTORS</span><span class="spec-summary torch-text" data-ja="吸魂鬼（ディメンター）の繁殖と不死性" data-en="Propagation &amp; Nature of Dementors">吸魂鬼（ディメンター）の繁殖と不死性</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="seven"><div class="spec-left"><span class="spec-code">05 // NUMBER SEVEN</span><span class="spec-summary torch-text" data-ja="魔法界で「7」が最も強力な数字とされる背景" data-en="Why Seven Is the Most Powerful Magical Number">魔法界で「7」が最も強力な数字とされる背景</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="gamp"><div class="spec-left"><span class="spec-code">06 // GAMP'S LAW</span><span class="spec-summary torch-text" data-ja="無から食事を生み出せない「変身術の5つの例外」" data-en="Gamp's Law &amp; The Five Principal Exceptions">無から食事を生み出せない「変身術の5つの例外」</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="squib"><div class="spec-left"><span class="spec-code">07 // MUGGLE-REPELLING</span><span class="spec-summary torch-text" data-ja="マグルとスクイブの目に映るホグワーツの姿" data-en="How Hogwarts Appears to Muggles &amp; Squibs">マグルとスクイブの目に映るホグワーツの姿</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="animagus"><div class="spec-left"><span class="spec-code">08 // ANIMAGUS RITUAL</span><span class="spec-summary torch-text" data-ja="満月の間「マンドレイクの葉」を口に含む動物もどきの儀式" data-en="The Grueling Ritual to Become an Animagus">満月の間「マンドレイクの葉」を口に含む動物もどきの儀式</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
        </div>
        <div class="spec-table" style="margin-top:-88px;">
            <div class="spec-row" data-id="tapestry"><div class="spec-left"><span class="spec-code">09 // BLACK TAPESTRY</span><span class="spec-summary torch-text" data-ja="一族の掟を破ると自動的に名前が焦げて消える家系図" data-en="The Self-Burning Black Family Tapestry">一族の掟を破ると自動的に名前が焦げて消える家系図</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="vow"><div class="spec-left"><span class="spec-code">10 // UNBREAKABLE VOW</span><span class="spec-summary torch-text" data-ja="「破れぬ誓い」に証人（ボンダー）が欠かせない仕組み" data-en="How the Bonder Seals an Unbreakable Vow">「破れぬ誓い」に証人（ボンダー）が欠かせない仕組み</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="elves"><div class="spec-left"><span class="spec-code">11 // HOGWARTS ELVES</span><span class="spec-summary torch-text" data-ja="ヘルガ・ハッフルパフが妖精たちを厨房へ招いた真意" data-en="Why Helga Hufflepuff Brought House-Elves to Hogwarts">ヘルガ・ハッフルパフが妖精たちを厨房へ招いた真意</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="muggleborn"><div class="spec-left"><span class="spec-code">12 // MUGGLE-BORN</span><span class="spec-summary torch-text" data-ja="マグル生まれの魔法使いに魔力が宿る遺伝的ルーツ" data-en="The Genetic Origin of Muggle-Born Magic">マグル生まれの魔法使いに魔力が宿る遺伝的ルーツ</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="patronus"><div class="spec-left"><span class="spec-code">13 // PATRONUS CURSE</span><span class="spec-summary torch-text" data-ja="闇の魔法使いが守護霊の呪文を唱えると起きる悲劇" data-en="What Happens When Dark Wizards Cast a Patronus">闇の魔法使いが守護霊の呪文を唱えると起きる悲劇</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="hatstall"><div class="spec-left"><span class="spec-code">14 // HATSTALL</span><span class="spec-summary torch-text" data-ja="組分け帽子が5分以上迷う「ハットストール」の該当者" data-en="True Hatstalls Who Baffled the Sorting Hat">組分け帽子が5分以上迷う「ハットストール」の該当者</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="obscurus"><div class="spec-left"><span class="spec-code">15 // OBSCURUS</span><span class="spec-summary torch-text" data-ja="魔力を抑圧された子に宿る闇の寄生体「オブスクルス」" data-en="The Dark Parasitic Force Known as an Obscurus">魔力を抑圧された子に宿る闇の寄生体「オブスクルス」</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="ghosts"><div class="spec-left"><span class="spec-code">16 // GHOSTS</span><span class="spec-summary torch-text" data-ja="ゴーストになれるのは「魔法使いだけ」という法則" data-en="Why Only Wizards Can Leave Imprints as Ghosts">ゴーストになれるのは「魔法使いだけ」という法則</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
        </div>
        <div class="section-header" id="story"><span class="section-num">02 / UNTOLD BACKSTORIES</span><h2 class="section-title torch-text" data-ja="物語の裏側と秘められた過去" data-en="Untold Character Backstories">物語の裏側と秘められた過去</h2></div>
        <div class="spec-table">
            <div class="spec-row" data-id="story_newt"><div class="spec-left"><span class="spec-code">HP // 01</span><span class="spec-summary torch-text" data-ja="ニュート・スキャマンダーがホグワーツを退学になった本当の経緯" data-en="The Real Story Behind Newt Scamander's Expulsion">ニュート・スキャマンダーがホグワーツを退学になった本当の経緯</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="story_prince"><div class="spec-left"><span class="spec-code">HP // 02</span><span class="spec-summary torch-text" data-ja="スネイプが自らを「半純血のプリンス」と名乗った由来" data-en="Why Snape Called Himself the Half-Blood Prince">スネイプが自らを「半純血のプリンス」と名乗った由来</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="story_ariana"><div class="spec-left"><span class="spec-code">HP // 03</span><span class="spec-summary torch-text" data-ja="ダンブルドアの妹アリアナの悲劇と抑圧された魔力の真相" data-en="The Tragedy of Ariana Dumbledore &amp; Suppressed Magic">ダンブルドアの妹アリアナの悲劇と抑圧された魔力の真相</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="story_peter"><div class="spec-left"><span class="spec-code">HP // 04</span><span class="spec-summary torch-text" data-ja="ピーター・ペティグリューがグリフィンドールに組分けされた背景" data-en="Why Peter Pettigrew Was Sorted into Gryffindor">ピーター・ペティグリューがグリフィンドールに組分けされた背景</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="fb_credence"><div class="spec-left"><span class="spec-code">FB // 01</span><span class="spec-summary torch-text" data-ja="クリーデンスの出生の秘密とダンブルドア家に伝わる不死鳥の伝承" data-en="Credence's True Lineage &amp; the Dumbledore Phoenix Legend">クリーデンスの出生の秘密とダンブルドア家に伝わる不死鳥の伝承</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="fb_queenie"><div class="spec-left"><span class="spec-code">FB // 02</span><span class="spec-summary torch-text" data-ja="心を読むクイニーがグリンデルバルドの言葉に惹かれた理由" data-en="Why Legilimens Queenie Turned to Grindelwald">心を読むクイニーがグリンデルバルドの言葉に惹かれた理由</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="fb_jacob"><div class="spec-left"><span class="spec-code">FB // 03</span><span class="spec-summary torch-text" data-ja="ヤコブ・コワルスキーの記憶が雨に打たれても完全には消えなかった訳" data-en="Why Jacob Kowalski's Memories Never Fully Faded">ヤコブ・コワルスキーの記憶が雨に打たれても完全には消えなかった訳</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="fb_flamel"><div class="spec-left"><span class="spec-code">FB // 04</span><span class="spec-summary torch-text" data-ja="ニコラス・フラメルが『ファンタビ』の戦いを経て賢者の石を手放すまで" data-en="Nicolas Flamel's Path to Destroying the Philosopher's Stone">ニコラス・フラメルが『ファンタビ』の戦いを経て賢者の石を手放すまで</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
        </div>
        <div class="section-header" id="legal"><span class="section-num">03 / WIZARDING LAW &amp; BANS</span><h2 class="section-title torch-text" data-ja="魔法界の法律と厳格な規制" data-en="Wizarding Law &amp; Restrictions">魔法界の法律と厳格な規制</h2></div>
        <div class="spec-table">
            <div class="spec-row" data-id="trace"><div class="spec-left"><span class="spec-code">01 // THE TRACE</span><span class="spec-summary torch-text" data-ja="未成年魔法使いを監視する「痕跡」の法律と盲点" data-en="Underage Magic Law &amp; Blind Spots of the Trace">未成年魔法使いを監視する「痕跡」の法律と盲点</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="timeturner"><div class="spec-left"><span class="spec-code">02 // TIME-TURNER</span><span class="spec-summary torch-text" data-ja="逆転時計に課された「5時間」の法定上限" data-en="The Five-Hour Statutory Limit on Time-Turners">逆転時計に課された「5時間」の法定上限</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="polyjuice"><div class="spec-left"><span class="spec-code">03 // POLYJUICE BAN</span><span class="spec-summary torch-text" data-ja="ポリジュース薬の厳格な規制と使用禁忌の対象" data-en="Strict Restrictions &amp; Taboos of Polyjuice Potion">ポリジュース薬の厳格な規制と使用禁忌の対象</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="felix"><div class="spec-left"><span class="spec-code">04 // FELIX FELICIS</span><span class="spec-summary torch-text" data-ja="幸運の液体「フェリックス・フェリシス」の競技・試験禁止令" data-en="Why Felix Felicis Is Banned in Exams &amp; Quidditch">幸運の液体「フェリックス・フェリシス」の競技・試験禁止令</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="bloodpact"><div class="spec-left"><span class="spec-code">05 // BLOOD TROTH</span><span class="spec-summary torch-text" data-ja="「血の誓い」が魔法省の法をも超える絶対契約である訳" data-en="Why a Blood Troth Surpasses Ministry Law">「血の誓い」が魔法省の法をも超える絶対契約である訳</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="rappaport"><div class="spec-left"><span class="spec-code">06 // RAPPAPORT'S LAW</span><span class="spec-summary torch-text" data-ja="北米魔法界を縛った「ラパポート法」と杖の携帯許可証" data-en="Rappaport's Law &amp; American Wand Permits">北米魔法界を縛った「ラパポート法」と杖の携帯許可証</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="portkey"><div class="spec-left"><span class="spec-code">07 // PORTKEY RULE</span><span class="spec-summary torch-text" data-ja="移動キーの無許可作成禁止と「ゴミ偽装規則」" data-en="Portkey Regulation &amp; The Rubbish Disguise Rule">移動キーの無許可作成禁止と「ゴミ偽装規則」</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="azkaban"><div class="spec-left"><span class="spec-code">08 // AZKABAN &amp; KISS</span><span class="spec-summary torch-text" data-ja="アズカバン島が監獄に転用された経緯と「吸魂鬼の接吻」" data-en="How Azkaban Became a Prison &amp; The Dementor's Kiss">アズカバン島が監獄に転用された経緯と「吸魂鬼の接吻」</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="expulsion"><div class="spec-left"><span class="spec-code">09 // EXPULSION LAW</span><span class="spec-summary torch-text" data-ja="ニュート・スキャマンダーがホグワーツを退学になった経緯" data-en="The Legal Circumstances of Newt Scamander's Expulsion">ニュート・スキャマンダーがホグワーツを退学になった経緯</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="unforgivable"><div class="spec-left"><span class="spec-code">10 // UNFORGIVABLE</span><span class="spec-summary torch-text" data-ja="「許されざる呪文」が終身刑に指定された1717年の法改正" data-en="How the Unforgivable Curses Became Life Sentences in 1717">「許されざる呪文」が終身刑に指定された1717年の法改正</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="breeding"><div class="spec-left"><span class="spec-code">11 // BREEDING BAN</span><span class="spec-summary torch-text" data-ja="1965年制定「実験的飼育禁止令」と新種交配の禁止" data-en="The 1965 Ban on Experimental Breeding">1965年制定「実験的飼育禁止令」と新種交配の禁止</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
            <div class="spec-row" data-id="secrecy"><div class="spec-left"><span class="spec-code">12 // STATUTE 1689</span><span class="spec-summary torch-text" data-ja="国際魔法使い連盟が定めた「国際機密保持法（1689年）」" data-en="The International Statute of Wizarding Secrecy (1689)">国際魔法使い連盟が定めた「国際機密保持法（1689年）」</span></div><span class="spec-arrow">INSPECT &rarr;</span></div>
        </div>
        <div class="section-header" id="beasts"><span class="section-num">04 / MAGICAL CREATURES</span><h2 class="section-title torch-text" data-ja="魔法生物の生態と分類" data-en="Magical Creatures &amp; Classification">魔法生物の生態と分類</h2></div>
        <div class="lore-grid">
            <article class="lore-card" data-id="beast_xxxxx"><span class="card-tag">CLASS // XXXXX</span><h3 class="torch-text" data-ja="最高危険度「XXXXX」に指定された最凶生物の基準" data-en="Criteria for the Ministry's Deadliest XXXXX Rating">最高危険度「XXXXX」に指定された最凶生物の基準</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_niffler"><span class="card-tag">CLASS // XXX</span><h3 class="torch-text" data-ja="ニフラーが光るものに執着する習性と「お腹の袋」の容量" data-en="The Niffler's Obsession with Shiny Objects &amp; Pouch Capacity">ニフラーが光るものに執着する習性と「お腹の袋」の容量</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_bowtruckle"><span class="card-tag">CLASS // XX</span><h3 class="torch-text" data-ja="ボウトラックルが「杖の木」を守る守護者である所以" data-en="Why Bowtruckles Guard Wand-Quality Trees">ボウトラックルが「杖の木」を守る守護者である所以</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_thunderbird"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="サンダーバードが危険を察知して嵐を呼ぶ仕組み" data-en="How the Thunderbird Senses Danger &amp; Creates Storms">サンダーバードが危険を察知して嵐を呼ぶ仕組み</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_occamy"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="オカミーの体が空間に合わせて伸縮する「卵殻奇形」" data-en="Choranaptyxic: How the Occamy Grows or Shrinks to Fit Space">オカミーの体が空間に合わせて伸縮する「卵殻奇形」</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_demiguise"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="デミガイズが「透明化」と「未来予知」を同時に行う仕組み" data-en="How the Demiguise Combines Invisibility with Precognition">デミガイズが「透明化」と「未来予知」を同時に行う仕組み</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_zouwu"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="ズーウーが1日に千里を駆ける力と「猫じゃらし」に弱い一面" data-en="The Zouwu's Thousand-League Leap &amp; Weakness for Cat Toys">ズーウーが1日に千里を駆ける力と「猫じゃらし」に弱い一面</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_erumpent"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="エルンペントの角に詰まった「爆発性液体」の危険性" data-en="The Explosive Fluid Inside an Erumpent's Horn">エルンペントの角に詰まった「爆発性液体」の危険性</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_swooping"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="スウーピング・イーヴルの毒が「悪い記憶だけを消す」特性" data-en="How Swooping Evil Venom Erases Bad Memories">スウーピング・イーヴルの毒が「悪い記憶だけを消す」特性</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_thestral"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="セストラルを見られる正確な条件（「死」の目撃だけでは見えない訳）" data-en="The Exact Condition Required to See Thestrals">セストラルを見られる正確な条件（「死」の目撃だけでは見えない訳）</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_phoenix"><span class="card-tag">CLASS // XXXX</span><h3 class="torch-text" data-ja="フェニックス（不死鳥）の涙の治癒力と「転生の日」" data-en="Healing Tears &amp; Burning Day of the Phoenix">フェニックス（不死鳥）の涙の治癒力と「転生の日」</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="beast_billywig"><span class="card-tag">CLASS // XXX</span><h3 class="torch-text" data-ja="ビリーウィグに刺されると「浮遊して多幸感に包まれる」仕組み" data-en="Why a Billywig Sting Causes Giddiness &amp; Levitation">ビリーウィグに刺されると「浮遊して多幸感に包まれる」仕組み</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
        </div>
        <div class="section-header" id="secrets"><span class="section-num">05 / BEHIND THE SCENES</span><h2 class="section-title torch-text" data-ja="撮影秘話と美術工芸" data-en="Production Craft &amp; Secrets">撮影秘話と美術工芸</h2></div>
        <div class="lore-grid">
            <article class="lore-card" data-id="prop_wands"><span class="card-tag">ARTIFACT // 01</span><h3 class="torch-text" data-ja="世界に一本も同じものがない杖" data-en="No Two Wands Alike">世界に一本も同じものがない杖</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_hall"><span class="card-tag">ARCHITECTURE // 02</span><h3 class="torch-text" data-ja="本物の石材と浮遊する蝋燭" data-en="Real Yorkstone &amp; Floating Candles">本物の石材と浮遊する蝋燭</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_coins"><span class="card-tag">PROP DESIGN // 03</span><h3 class="torch-text" data-ja="一から鋳造された魔法界の通貨" data-en="Minting Wizarding Currency">一から鋳造された魔法界の通貨</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_castle"><span class="card-tag">MINIATURE // 04</span><h3 class="torch-text" data-ja="86人の職人が組んだホグワーツ城模型" data-en="The 1:24 Scale Hogwarts Model">86人の職人が組んだホグワーツ城模型</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_potions"><span class="card-tag">SET DRESSING // 05</span><h3 class="torch-text" data-ja="手書きラベルが貼られた約1000本の薬瓶" data-en="Hand-Labeled Potion Jars">手書きラベルが貼られた約1000本の薬瓶</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_dress"><span class="card-tag">COSTUME DESIGN // 06</span><h3 class="torch-text" data-ja="青い背景に映えるようピンクに変更されたドレス" data-en="Why Hermione's Gown Changed from Blue to Pink">青い背景に映えるようピンクに変更されたドレス</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_crew"><span class="card-tag">FINE ART // 07</span><h3 class="torch-text" data-ja="校長室の肖像画に描かれた制作スタッフたち" data-en="Filmmakers Immortalized in Headmaster Portraits">校長室の肖像画に描かれた制作スタッフたち</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_prophet"><span class="card-tag">GRAPHIC DESIGN // 08</span><h3 class="torch-text" data-ja="一瞬しか映らない記事まで書き下ろされた日刊予言者新聞" data-en="Fully Written Articles Inside the Daily Prophet">一瞬しか映らない記事まで書き下ろされた日刊予言者新聞</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_sweets"><span class="card-tag">PACKAGING // 09</span><h3 class="torch-text" data-ja="成分表示まで作り込まれたハニーデュークスのお菓子" data-en="Over 200 Custom Packages for Honeydukes">成分表示まで作り込まれたハニーデュークスのお菓子</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_tableware"><span class="card-tag">METALWORK // 10</span><h3 class="torch-text" data-ja="紋章が刻印された本物の真鍮・銀メッキ食器" data-en="Custom-Stamped Metal Tableware in the Great Hall">紋章が刻印された本物の真鍮・銀メッキ食器</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_buckbeak"><span class="card-tag">CREATURE FX // 11</span><h3 class="torch-text" data-ja="羽毛を1本ずつ手植えしたバックビークの模型" data-en="Hand-Glued Feathers on the Buckbeak Animatronic">羽毛を1本ずつ手植えしたバックビークの模型</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_mural"><span class="card-tag">SCENIC ART // 12</span><h3 class="torch-text" data-ja="3ヶ月かけて壁に直接手描きされたブラック家の家系図" data-en="Hand-Painting the Black Family Tapestry Mural">3ヶ月かけて壁に直接手描きされたブラック家の家系図</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_sound"><span class="card-tag">SOUND DESIGN // 13</span><h3 class="torch-text" data-ja="氷の軋みや動物の声から作られた魔法の音響" data-en="Creating Magical Creature Sounds from Ice &amp; Animals">氷の軋みや動物の声から作られた魔法の音響</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_orrery"><span class="card-tag">MECHANICS // 14</span><h3 class="torch-text" data-ja="実際に歯車が噛み合って動く校長室の天体儀" data-en="Working Clockwork Instruments in Dumbledore's Office">実際に歯車が噛み合って動く校長室の天体儀</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_books"><span class="card-tag">BOOKBINDING // 15</span><h3 class="torch-text" data-ja="大量の電話帳を改装して作られた魔導書" data-en="Thousands of Phone Books Rebound as Spellbooks">大量の電話帳を改装して作られた魔導書</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_uniform"><span class="card-tag">WARDROBE // 16</span><h3 class="torch-text" data-ja="シリーズ後半に向けて少しずつ色褪せさせた制服" data-en="Gradually Fading Hogwarts Uniforms Across Films">シリーズ後半に向けて少しずつ色褪せさせた制服</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_voldemort"><span class="card-tag">WARDROBE // 17</span><h3 class="torch-text" data-ja="分霊箱が壊れるたびに少しずつ色褪せていったヴォルデモートの衣装" data-en="How Voldemort's Robes Faded as Horcruxes Were Destroyed">分霊箱が壊れるたびに少しずつ色褪せていったヴォルデモートの衣装</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_glasses"><span class="card-tag">EYEWEAR // 18</span><h3 class="torch-text" data-ja="撮影中に160本以上作られたハリーの丸眼鏡" data-en="Over 160 Pairs of Harry's Round Glasses">撮影中に160本以上作られたハリーの丸眼鏡</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_cars"><span class="card-tag">VEHICLES // 19</span><h3 class="torch-text" data-ja="暴れ柳のシーンのために14台破壊された空飛ぶフォード・アングリア" data-en="Fourteen Ford Anglias Used for the Whomping Willow">暴れ柳のシーンのために14台破壊された空飛ぶフォード・アングリア</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
            <article class="lore-card" data-id="prop_tutor"><span class="card-tag">ON SET // 20</span><h3 class="torch-text" data-ja="本当に宿題をしながら撮影された大広間の勉強シーン" data-en="Actors Doing Real Schoolwork in Great Hall Scenes">本当に宿題をしながら撮影された大広間の勉強シーン</h3><span class="card-more">VIEW ARCHIVE &rarr;</span></article>
        </div>
    </main>
    <footer data-ja="本サイトは個人運営の非公式・非営利ファンアーカイブであり、J.K.ローリング氏およびワーナー・ブラザースとは一切関係ありません。" data-en="UNOFFICIAL & NON-PROFIT FAN ARCHIVE — NOT AFFILIATED WITH J.K. ROWLING OR WARNER BROS. ENTERTAINMENT INC.">UNOFFICIAL FAN ARCHIVE &mdash; WIZARDING WORLD AND HARRY POTTER ARE TRADEMARKS OF WARNER BROS. ENTERTAINMENT INC.</footer>
    <button class="back-to-top" id="backToTop" aria-label="Back to Top">&uarr; TOP</button>
    <div class="modal-overlay" id="detailModal">
        <button class="modal-close" id="modalClose">&times;</button>
        <div class="modal-visual" id="modalVisual"></div>
        <div class="modal-body">
            <span class="modal-tag" id="modalTag"></span>
            <h2 class="modal-title torch-text" id="modalTitle"></h2>
            <p class="modal-desc torch-text" id="modalDesc"></p>
            <div class="modal-nav">
                <button class="modal-nav-btn" id="modalPrev">&larr; PREV</button>
                <span class="modal-counter" id="modalCounter">01 / 16</span>
                <button class="modal-nav-btn" id="modalNext">NEXT &rarr;</button>
            </div>
        </div>
    </div>
    <script>
        let currentLang = 'ja', activeIndex = -1;
        const archiveData = {
            wand: {
                tag: '01 // WAND CORE PHYSICS',
                svg: `<svg viewBox="0 0 400 400"><path d="M90 310 L315 85" stroke="#cfd4dc" stroke-width="3" stroke-linecap="round"/><circle cx="135" cy="265" r="7" fill="#101012" stroke="#cfd4dc" stroke-width="1.5"/><circle cx="180" cy="220" r="6" fill="#101012" stroke="#cfd4dc" stroke-width="1.5"/><circle cx="222" cy="178" r="5" fill="#101012" stroke="#cfd4dc" stroke-width="1.5"/><circle cx="315" cy="85" r="4" fill="#fff0c2"/></svg>`,
                ja: { title: '杖の芯に宿る3種の特性と相性', desc: 'オリバンダー老人が扱う最高級の芯は3種類に大別されます。不死鳥の尾羽は最も希少で幅広い魔法に適応する反面、持ち主を選ぶ気難しさがあり、ドラゴンの心臓の琴線は最も強力な魔力を生み出す代わりに闇の魔術へ傾きやすい性質を持ちます。一方、ユニコーンの尾の毛は最も安定した魔法を放ち、闇の魔術に最も染まりにくいのが特徴です。補足として、伝説の「ニワトコの杖」には例外的にセストラルの尾毛が使われています。' },
                en: { title: 'Three Wand Core Types & Compatibility', desc: 'Ollivander uses three supreme cores: phoenix feather (rarest, widest magical range, but hardest to win over), dragon heartstring (most powerful, yet quickest to turn to the Dark Arts), and unicorn hair (most consistent and least prone to Dark magic). Notably, the legendary Elder Wand uniquely contains a Thestral tail hair.' }
            },
            portrait: {
                tag: '02 // PORTRAIT SENTIENCE',
                svg: `<svg viewBox="0 0 400 400"><rect x="102" y="62" width="196" height="276" fill="none" stroke="rgba(207,212,220,0.5)" stroke-width="1.4"/><rect x="116" y="76" width="168" height="248" fill="none" stroke="rgba(207,212,220,0.24)" stroke-width="0.9"/><circle cx="200" cy="162" r="30" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.2"/><path d="M148 282 C152 225, 248 225, 252 282" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.2"/></svg>`,
                ja: { title: '動く肖像画に魂は宿っているのか', desc: 'ホグワーツの肖像画に本人の魂は宿っておらず、画家が魔法で焼き付けた「本人の口癖や仕草、表面的な性格の写し」が動いているに過ぎません。ただし例外として、歴代校長室の肖像画だけは生前に本人と長い対話を重ねて知恵を教え込まれるため、深い助言能力を備えています。' },
                en: { title: 'Whether Souls Inhabit Moving Portraits', desc: 'Hogwarts portraits do not contain the soul of the deceased; they are merely enchanted reflections of the subject’s mannerisms and favorite phrases. However, Headmasters’ portraits are uniquely trained through years of conversation with their living subjects to offer genuine wisdom.' }
            },
            platform: {
                tag: '03 // PLATFORM 9 ¾',
                svg: `<svg viewBox="0 0 400 400"><path d="M112 315 L112 175 A88 88 0 0 1 288 175 L288 315" fill="none" stroke="rgba(207,212,220,0.5)" stroke-width="1.4"/><line x1="82" y1="315" x2="318" y2="315" stroke="rgba(207,212,220,0.45)" stroke-width="1.2"/><circle cx="200" cy="168" r="44" fill="none" stroke="rgba(255,240,194,0.55)" stroke-width="1.1"/><text x="200" y="176" text-anchor="middle" fill="#fff5cc" font-family="serif" font-size="24" font-style="italic">9 ¾</text></svg>`,
                ja: { title: 'キングズ・クロス駅に隠された別の番線', desc: 'ホグワーツ特急が発着する9と3/4番線以外にも、キングズ・クロス駅には複数の隠し番線が存在します。例えば「7と1/2番線」からはヨーロッパ大陸の魔法使い専用の村々へ向かう長距離列車が発着するほか、大規模な国際イベントの開催時にのみ開かれる臨時番線も設けられています。' },
                en: { title: 'Hidden Platforms at King’s Cross', desc: 'Beyond Platform 9¾, King’s Cross conceals several other magical platforms, such as Platform 7½ for continental trains serving all-wizarding European villages, as well as temporary platforms opened strictly for major wizarding events.' }
            },
            dementor: {
                tag: '04 // DEMENTORS',
                svg: `<svg viewBox="0 0 400 400"><path d="M200 68 C145 125, 130 220, 142 332 Q172 308 200 336 Q228 308 258 332 C270 220, 255 125, 200 68 Z" fill="none" stroke="rgba(207,212,220,0.48)" stroke-width="1.3"/><circle cx="200" cy="148" r="18" fill="none" stroke="rgba(207,212,220,0.28)" stroke-dasharray="2 4"/></svg>`,
                ja: { title: '吸魂鬼（ディメンター）の繁殖と不死性', desc: 'ディメンターは生物のように交配して増えるのではなく、絶望や腐敗が蔓延する場所に「霧や菌類のように自然発生」します。物理的に殺すことは不可能ですが、人間の幸福や希望が取り戻されて絶望が失われると、数を減らして弱体化していきます。' },
                en: { title: 'Propagation & Nature of Dementors', desc: 'Dementors do not breed like living creatures; instead, they grow like fungi wherever decay and despair fester. While they cannot be physically destroyed, their numbers dwindle when deprived of human despair.' }
            },
            seven: {
                tag: '05 // NUMBER SEVEN',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,72 300,120 325,228 256,315 144,315 75,228 100,120" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.3"/><circle cx="200" cy="200" r="78" fill="none" stroke="rgba(207,212,220,0.22)" stroke-dasharray="3 5"/><text x="200" y="218" text-anchor="middle" fill="#fff0c2" font-family="serif" font-size="54" font-style="italic">7</text></svg>`,
                ja: { title: '魔法界で「7」が最も強力な数字とされる背景', desc: '古代数秘術において「7」は最も強い魔力を秘めた数字とされているため、魔法界のあらゆる制度や現象にこの法則が根付いています。ホグワーツの在学期間（7年）、クィディッチの選手数（7人）、ウィーズリー家の子ども（7人）、そしてヴォルデモートが魂を7分割しようとした執着もその表れです。' },
                en: { title: 'Why Seven Is the Most Powerful Magical Number', desc: 'Because Arithmancy regards seven as the most powerfully magical number, it governs countless aspects of wizarding life—from seven years at Hogwarts and seven Quidditch players per team to the seven Weasley children and Voldemort’s quest for a seven-part soul.' }
            },
            gamp: {
                tag: '06 // GAMP’S LAW',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,82 308,268 92,268" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.3"/><circle cx="200" cy="206" r="52" fill="none" stroke="#fff0c2" stroke-width="1.2"/><line x1="138" y1="268" x2="262" y2="144" stroke="rgba(207,212,220,0.35)" stroke-width="1"/></svg>`,
                ja: { title: '無から食事を生み出せない「変身術の5つの例外」', desc: '魔法を使えば何でも生み出せるように見えますが、「ガンプの基本変身術の法則」には5つの例外が定められており、その筆頭が「食べ物」です。無から食料を創り出すことは不可能なため、すでに別の場所にある料理を呼び寄せるか、量を増やすことしかできません。' },
                en: { title: 'Gamp’s Law & The Five Principal Exceptions', desc: 'Magic cannot conjure everything from nothing. Under Gamp’s Law of Elemental Transfiguration, food is the first of five Principal Exceptions—wizards can summon, multiply, or transform existing food, but never create it out of thin air.' }
            },
            squib: {
                tag: '07 // MUGGLE-REPELLING',
                svg: `<svg viewBox="0 0 400 400"><rect x="115" y="115" width="170" height="170" fill="none" stroke="rgba(207,212,220,0.4)" stroke-width="1.3" transform="rotate(45 200 200)"/><circle cx="200" cy="200" r="64" fill="none" stroke="rgba(207,212,220,0.3)" stroke-dasharray="4 4"/><line x1="155" y1="245" x2="245" y2="155" stroke="#fff0c2" stroke-width="1.4"/></svg>`,
                ja: { title: 'マグルとスクイブの目に映るホグワーツの姿', desc: 'ホグワーツ城には強力な「マグル除けの呪文」がかけられており、マグルが近づくと「危険・立ち入り禁止」の看板が掲げられた荒れ果てた廃墟にしか見えません。一方で魔法族の血を引くスクイブは、魔法は使えなくてもホグワーツ本来の姿を認識できます。' },
                en: { title: 'How Hogwarts Appears to Muggles & Squibs', desc: 'Protected by Muggle-Repelling Charms, Hogwarts appears to Muggles as a moldering ruin bearing a danger sign. Squibs, however, despite lacking magical powers, are still able to see the castle in its true form.' }
            },
            animagus: {
                tag: '08 // ANIMAGUS RITUAL',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="145" r="42" fill="none" stroke="#fff0c2" stroke-width="1.2"/><path d="M200 195 C170 225, 175 275, 200 305 C225 275, 230 225, 200 195 Z" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><line x1="200" y1="210" x2="200" y2="290" stroke="rgba(207,212,220,0.4)" stroke-width="1"/></svg>`,
                ja: { title: '満月の間「マンドレイクの葉」を口に含む動物もどきの儀式', desc: '動物もどきになるには、満月から次の満月までの丸一ヶ月間、一枚のマンドレイクの葉を口に含み続け、決して飲み込んだり吐き出したりしてはなりません。その後、唾液を含んだ葉を純銀の露とともに水晶の小瓶へ入れ、稲妻が走る嵐の夜を待って変身薬を飲み干すという過酷な手順を踏みます。' },
                en: { title: 'The Grueling Ritual to Become an Animagus', desc: 'To become an Animagus, one must hold a single Mandrake leaf in their mouth from full moon to full moon without swallowing it, place it in a crystal phial with silver dew, and wait for an electrical storm before drinking the potion.' }
            },
            tapestry: {
                tag: '09 // BLACK TAPESTRY',
                svg: `<svg viewBox="0 0 400 400"><line x1="200" y1="80" x2="200" y2="160" stroke="#cfd4dc" stroke-width="1.3"/><line x1="120" y1="160" x2="280" y2="160" stroke="#cfd4dc" stroke-width="1.3"/><line x1="120" y1="160" x2="120" y2="260" stroke="#cfd4dc" stroke-width="1.3"/><line x1="280" y1="160" x2="280" y2="260" stroke="rgba(207,212,220,0.3)" stroke-dasharray="3 4"/><circle cx="120" cy="275" r="14" fill="none" stroke="#cfd4dc" stroke-width="1.2"/><circle cx="280" cy="275" r="14" fill="none" stroke="#fff0c2" stroke-width="1.2" stroke-dasharray="2 3"/></svg>`,
                ja: { title: '一族の掟を破ると自動的に名前が焦げて消える家系図', desc: 'グリモールド・プレイス12番地の壁を覆うブラック家のタペストリーには監視の魔法が織り込まれています。一族の誰かがマグルと結婚したり家名を汚したりすると、当主が杖を振るまでもなく、タペストリー上の名前が自動的に焼き焦げて消滅する仕組みです。' },
                en: { title: 'The Self-Burning Black Family Tapestry', desc: 'Woven with surveillance magic at 12 Grimmauld Place, the Black family tapestry automatically scorches and burns away the name of any member who marries a Muggle or betrays pure-blood ideals.' }
            },
            vow: {
                tag: '10 // UNBREAKABLE VOW',
                svg: `<svg viewBox="0 0 400 400"><path d="M120 200 C150 155, 250 155, 280 200 C250 245, 150 245, 120 200 Z" fill="none" stroke="#fff0c2" stroke-width="1.3"/><path d="M140 200 C170 175, 230 175, 260 200 C230 225, 170 225, 140 200 Z" fill="none" stroke="#cfd4dc" stroke-width="1.2"/><line x1="200" y1="95" x2="200" y2="165" stroke="#cfd4dc" stroke-width="1.4"/></svg>`,
                ja: { title: '「破れぬ誓い」に証人（ボンダー）が欠かせない仕組み', desc: '破れぬ誓いを結ぶ際は、誓約を交わす2人の他に必ず「証人（ボンダー）」が立ち会い、組んだ手に杖先を当てなければなりません。誓いの言葉ごとに証人の杖から細い炎の舌が伸び、2人の手を3本の炎の鎖で縛ることで魔力が拘束され、破った瞬間に命を奪う呪いが発動するからです。' },
                en: { title: 'How the Bonder Seals an Unbreakable Vow', desc: 'A third wizard—the Bonder—must place their wand tip on the clasped hands of the two participants. With each promise spoken, a tongue of flame shoots from the wand to bind their joined hands in three fiery chains, ensuring instant death if broken.' }
            },
            elves: {
                tag: '11 // HOGWARTS ELVES',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,90 295,155 260,275 140,275 105,155" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.3"/><circle cx="200" cy="195" r="36" fill="none" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: 'ヘルガ・ハッフルパフが妖精たちを厨房へ招いた真意', desc: 'ホグワーツの地下厨房に100人以上の屋敷しもべ妖精が暮らしているのは、創設者ヘルガ・ハッフルパフが「純血の貴族屋敷で過酷な虐待を受けていた妖精たちに、安全で平穏な避難場所を与えるため」に城へ招き入れたのが始まりです。' },
                en: { title: 'Why Helga Hufflepuff Brought House-Elves to Hogwarts', desc: 'Over a hundred house-elves live and work in the Hogwarts kitchens because co-founder Helga Hufflepuff deliberately offered them refuge at the castle to protect them from abuse in pure-blood manors.' }
            },
            muggleborn: {
                tag: '12 // MUGGLE-BORN',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="120" r="32" fill="none" stroke="rgba(207,212,220,0.35)" stroke-dasharray="3 4"/><line x1="200" y1="152" x2="200" y2="248" stroke="rgba(207,212,220,0.35)" stroke-dasharray="3 4"/><circle cx="200" cy="280" r="36" fill="none" stroke="#fff0c2" stroke-width="1.4"/></svg>`,
                ja: { title: 'マグル生まれの魔法使いに魔力が宿る遺伝的ルーツ', desc: 'マグルの両親から魔法使いが生まれるのは突然変異ではなく、何世代も前の先祖に魔法族から追放された「スクイブ」がおり、マグル社会に溶け込んだ家系の中で眠っていた魔法の遺伝子が再び発現するためです。' },
                en: { title: 'The Genetic Origin of Muggle-Born Magic', desc: 'Muggle-born wizards inherit magic through a distant Squib ancestor who married into a Muggle family, allowing dormant magical genes to resurface generations later.' }
            },
            patronus: {
                tag: '13 // PATRONUS CURSE',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="95" fill="none" stroke="rgba(207,212,220,0.4)" stroke-width="1.2"/><circle cx="200" cy="200" r="62" fill="none" stroke="#fff0c2" stroke-width="1.3"/><circle cx="200" cy="200" r="28" fill="none" stroke="#cfd4dc" stroke-width="1.2"/></svg>`,
                ja: { title: '闇の魔法使いが守護霊の呪文を唱えると起きる悲劇', desc: '守護霊の呪文は純粋な幸福の記憶を糧とするため、闇の魔術に染まった者が唱えると守護霊は現れず、杖先から無数のウジ虫が噴き出して術者自身を食い殺すという恐ろしい伝承（闇の魔法使いラシディアンの逸話）が残されています。' },
                en: { title: 'What Happens When Dark Wizards Cast a Patronus', desc: 'Because the Patronus Charm requires pure, uncorrupted happiness, Dark wizards who attempt it risk having maggots erupt from their wands and devour them alive, as recorded in the tale of Raczidian.' }
            },
            hatstall: {
                tag: '14 // HATSTALL',
                svg: `<svg viewBox="0 0 400 400"><path d="M105 275 Q200 255 295 275 L235 110 Q205 95 190 125 Z" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><line x1="165" y1="210" x2="235" y2="210" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: '組分け帽子が5分以上迷う「ハットストール」の該当者', desc: '組分け帽子が寮の決定に5分以上悩む現象は「ハットストール」と呼ばれ、ハリーの時代前後ではマクゴナガル先生（グリフィンドールかレイブンクロー）とピーター・ペティグリュー（グリフィンドールかスリザリン）のみが該当します。補足として、ハーマイオニー（約4分・レイブンクローと迷う）とネビル（約4分・ハッフルパフと迷う）もハットストール寸前の準ハットストールでした。' },
                en: { title: 'True Hatstalls Who Baffled the Sorting Hat', desc: 'A true Hatstall occurs when the Sorting Hat takes over five minutes to decide—happening only to Minerva McGonagall (Gryffindor/Ravenclaw) and Peter Pettigrew (Gryffindor/Slytherin) in Harry’s era. Notably, both Hermione Granger (Ravenclaw/Gryffindor) and Neville Longbottom (Hufflepuff/Gryffindor) came very close at around four minutes.' }
            },
            obscurus: {
                tag: '15 // OBSCURUS',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="85" fill="none" stroke="rgba(207,212,220,0.35)" stroke-dasharray="4 6"/><path d="M145 220 Q180 140 200 200 T255 180" fill="none" stroke="#fff0c2" stroke-width="1.5"/></svg>`,
                ja: { title: '魔力を抑圧された子に宿る闇の寄生体「オブスクルス」', desc: '虐待や迫害によって自分の魔法を無理やり抑え込んだ子ども（オブスキュリアル）の体内には、抑圧された魔力が闇の寄生体「オブスクルス」として宿ります。感情が限界を超えると黒い暴風となって暴走し宿主の命を削るため、ほとんどが10歳前後までに命を落とします。補足として、『ファンタスティック・ビースト』のクリーデンスや、ダンブルドアの妹アリアナもこのオブスキュリアルでした。' },
                en: { title: 'The Dark Parasitic Force Known as an Obscurus', desc: 'When a magical child suppresses their powers through abuse or fear, their repressed magic manifests as a dark parasitic force called an Obscurus, which violently erupts under distress and rarely lets the host survive past childhood. Notably, both Credence Barebone in Fantastic Beasts and Dumbledore’s sister Ariana were Obscurials.' }
            },
            ghosts: {
                tag: '16 // GHOSTS',
                svg: `<svg viewBox="0 0 400 400"><path d="M150 295 L150 165 A50 50 0 0 1 250 165 L250 295 Q225 275 200 295 Q175 275 150 295 Z" fill="none" stroke="rgba(207,212,220,0.55)" stroke-width="1.3"/><circle cx="185" cy="160" r="4" fill="#fff0c2"/><circle cx="215" cy="160" r="4" fill="#fff0c2"/></svg>`,
                ja: { title: 'ゴーストになれるのは「魔法使いだけ」という法則', desc: '死後に「ゴースト（魂の痕跡）」として現世に留まる選択ができるのは魔法使いだけであり、マグルはどれほど死を恐れてもゴーストになることはできません。ただしゴーストは実体を持たず食事の味も感じられないため、多くの魔法使いは「先へ進む」道を選びます。' },
                en: { title: 'Why Only Wizards Can Leave Imprints as Ghosts', desc: 'Only witches and wizards have the ability to leave a pale imprint of their departed soul upon the earth as a ghost—Muggles cannot. Because ghosts can never taste food or truly experience life again, most wizards choose to move on instead.' }
            },
            story_newt: {
                tag: 'HP // 01',
                svg: `<svg viewBox="0 0 400 400"><path d="M120 120 L280 280 M280 120 L120 280" stroke="#fff0c2" stroke-width="1.4"/><circle cx="200" cy="200" r="95" fill="none" stroke="#cfd4dc" stroke-width="1.3"/></svg>`,
                ja: { title: 'ニュート・スキャマンダーがホグワーツを退学になった本当の経緯', desc: 'ホグワーツ在学中、人命を危険に晒す魔法生物を校内に持ち込んだ罪でニュート・スキャマンダーは退学処分となりました。しかし実際の原因は親しい友人リタ・レストレンジの実験事故であり、ニュートが彼女の罪をすべて被ったためで、ダンブルドアは最後まで退学処分に強く反対していました。' },
                en: { title: 'The Real Story Behind Newt Scamander’s Expulsion', desc: 'Newt Scamander was expelled from Hogwarts for endangering human life with a magical beast. In truth, he took the blame for an experiment caused by his close friend Leta Lestrange, and Albus Dumbledore argued fiercely against his expulsion.' }
            },
            story_prince: {
                tag: 'HP // 02',
                svg: `<svg viewBox="0 0 400 400"><rect x="135" y="95" width="130" height="210" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><polygon points="200,135 220,165 180,165" fill="none" stroke="#fff0c2" stroke-width="1.3"/></svg>`,
                ja: { title: 'スネイプが自らを「半純血のプリンス」と名乗った由来', desc: 'セブルス・スネイプが学生時代の教科書に記した「半純血のプリンス」という異名は、純血の魔女であった母アイリーン・プリンスの旧姓「プリンス（Prince）」と、マグルの父トバイアス・スネイプの間に生まれた「半純血（Half-Blood）」を組み合わせたものです。' },
                en: { title: 'Why Snape Called Himself the Half-Blood Prince', desc: 'The moniker Severus Snape wrote in his school textbook combined his mother Eileen Prince’s maiden surname with his status as the son of a pure-blood witch and a Muggle father, Tobias Snape.' }
            },
            story_ariana: {
                tag: 'HP // 03',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="85" fill="none" stroke="rgba(207,212,220,0.4)" stroke-dasharray="3 5"/><circle cx="200" cy="200" r="35" fill="none" stroke="#fff0c2" stroke-width="1.4"/></svg>`,
                ja: { title: 'ダンブルドアの妹アリアナの悲劇と抑圧された魔力の真相', desc: '幼少期にマグルの少年たちに魔法を目撃されて襲撃を受けたショックから、アリアナ・ダンブルドアは自分の魔力を心の奥に閉じ込めるようになりました。その結果、感情が高ぶると制御不能の魔力が暴発する体質（オブスキュリアル）となり、三つ巴の決闘の渦中で命を落とす悲劇に繋がりました。' },
                en: { title: 'The Tragedy of Ariana Dumbledore & Suppressed Magic', desc: 'Traumatized after being attacked by Muggle boys who saw her perform magic, Ariana Dumbledore turned her magic inward—causing unstable outbursts that ultimately led to her tragic death during a three-way duel.' }
            },
            story_peter: {
                tag: 'HP // 04',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,85 290,265 110,265" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><circle cx="200" cy="205" r="32" fill="none" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: 'ピーター・ペティグリューがグリフィンドールに組分けされた背景', desc: '臆病で保身的なピーター・ペティグリューはスリザリンと5分以上迷う「ハットストール」の末にグリフィンドールへ入りました。組分け帽子は彼の中に眠る「強い者に憧れ、英雄の傍に立ちたいという勇気への渇望」を見抜いたためであり、後に組分け帽子自身もこの判断を悔やむ素振りを見せています。' },
                en: { title: 'Why Peter Pettigrew Was Sorted into Gryffindor', desc: 'Following a five-minute Hatstall between Slytherin and Gryffindor, the Sorting Hat placed Peter Pettigrew in Gryffindor after sensing a spark of admiration for bravery—a decision the Hat later refused to admit was a mistake.' }
            },
            fb_credence: {
                tag: 'FB // 01',
                svg: `<svg viewBox="0 0 400 400"><path d="M200 95 Q235 165 200 235 Q165 165 200 95 Z" fill="none" stroke="#fff0c2" stroke-width="1.4"/><circle cx="200" cy="255" r="22" fill="none" stroke="#cfd4dc" stroke-width="1.2"/></svg>`,
                ja: { title: 'クリーデンスの出生の秘密とダンブルドア家に伝わる不死鳥の伝承', desc: 'クリーデンス・ベアボーンの正体は、アルバス・ダンブルドアの弟アバーフォースの息子（アウレリウス・ダンブルドア）でした。ダンブルドア家には「一族の者が絶望的な危機に陥ると不死鳥が現れる」という古い言い伝えがあり、クリーデンスの元に現れた雛がその血統の証となりました。' },
                en: { title: 'Credence’s True Lineage & the Dumbledore Phoenix Legend', desc: 'Credence Barebone was revealed to be Aurelius Dumbledore, the son of Albus’s brother Aberforth—confirmed when a baby phoenix appeared to him in accordance with the ancient Dumbledore family legend.' }
            },
            fb_queenie: {
                tag: 'FB // 02',
                svg: `<svg viewBox="0 0 400 400"><path d="M125 200 Q200 125 275 200 Q200 275 125 200 Z" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><circle cx="200" cy="200" r="26" fill="none" stroke="#fff0c2" stroke-width="1.3"/></svg>`,
                ja: { title: '心を読むクイニーがグリンデルバルドの言葉に惹かれた理由', desc: '生まれつきの開心術士（レジリメンス）であるクイニー・ゴールドスタインは、周囲の人間やマグルたちの恐怖・偏見の心の声を常に聞き続けていました。そのため、ノー・マジのヤコブと自由に結婚できる世界を約束したグリンデルバルドの甘言に心の隙を突かれることになりました。' },
                en: { title: 'Why Legilimens Queenie Turned to Grindelwald', desc: 'As a natural Legilimens constantly hearing the unspoken fears and prejudices around her, Queenie Goldstein was uniquely vulnerable to Grindelwald’s promise of a world where she could freely marry No-Maj Jacob Kowalski.' }
            },
            fb_jacob: {
                tag: 'FB // 03',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="75" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><path d="M175 195 Q200 225 225 195" fill="none" stroke="#fff0c2" stroke-width="1.4"/></svg>`,
                ja: { title: 'ヤコブ・コワルスキーの記憶が雨に打たれても完全には消えなかった訳', desc: 'ニューヨークで降らせた忘却の雨には「悪い記憶だけを消す」スウーピング・イーヴルの毒液が使われていました。ノー・マジであるヤコブにとって、ニュートたちと過ごした魔法界での日々は人生で最も幸福な記憶だったため、雨に打たれても心の奥に残り続け、パン屋の菓子という形で蘇りました。' },
                en: { title: 'Why Jacob Kowalski’s Memories Never Fully Faded', desc: 'Because the rain over New York used Swooping Evil venom—which erases only bad memories—Jacob’s joyful experiences with Newt and Queenie remained intact beneath the surface, inspiring the magical shapes of his pastries.' }
            },
            fb_flamel: {
                tag: 'FB // 04',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,95 275,200 200,305 125,200" fill="none" stroke="#fff0c2" stroke-width="1.4"/><circle cx="200" cy="200" r="28" fill="none" stroke="#cfd4dc" stroke-width="1.2"/></svg>`,
                ja: { title: 'ニコラス・フラメルが『ファンタビ』の戦いを経て賢者の石を手放すまで', desc: '600年以上生き続けた錬金術師ニコラス・フラメルは、1927年のパリでグリンデルバルドの青い炎から街を救うため久々に魔法の現場へ立ちました。その後、友人ダンブルドアと「賢者の石」を狙うヴォルデモートの脅威を協議した末、石を破壊して妻ペレネレと共に静かに人生の幕を閉じる道を選びました。' },
                en: { title: 'Nicolas Flamel’s Path to Destroying the Philosopher’s Stone', desc: 'After stepping out of seclusion in 1927 to help save Paris from Grindelwald’s fire, the 600-year-old alchemist eventually agreed with Dumbledore to destroy the Philosopher’s Stone to keep it from Voldemort, peacefully ending his extended life.' }
            },
            trace: {
                tag: '01 // THE TRACE LAW',
                svg: `<svg viewBox="0 0 400 400"><path d="M65 200 Q200 100 335 200 Q200 300 65 200 Z" fill="none" stroke="rgba(207,212,220,0.5)" stroke-width="1.3"/><circle cx="200" cy="200" r="44" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><circle cx="200" cy="200" r="16" fill="none" stroke="#fff0c2" stroke-width="1.4"/><circle cx="200" cy="200" r="4" fill="#fff0c2"/></svg>`,
                ja: { title: '未成年魔法使いを監視する「痕跡」の法律と盲点', desc: '1875年制定の「未成年魔法使いの妥当なる制限令」に基づき、17歳未満の魔法使いには「痕跡」がかけられます。しかしこれは個人ではなく「周囲で魔法が使われた事実」を検知する仕組みのため、親が日常的に魔法を使う純血家庭では子どもの魔法使用を魔法省が判別できず、各家庭の監督に委ねられています。' },
                en: { title: 'Underage Magic Law & Blind Spots of the Trace', desc: 'Under the Decree for the Reasonable Restriction of Underage Sorcery (1875), wizards under seventeen carry the Trace. Because it detects magic used in their vicinity rather than the individual, the Ministry cannot distinguish underage casting in pure-blood homes and relies on parents.' }
            },
            timeturner: {
                tag: '02 // TIME-TURNER LIMIT',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="118" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.3"/><circle cx="200" cy="200" r="76" fill="none" stroke="rgba(207,212,220,0.4)" stroke-width="1.1"/><polygon points="174,142 226,142 200,200" fill="none" stroke="#fff0c2" stroke-width="1.2"/><polygon points="174,258 226,258 200,200" fill="none" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: '逆転時計に課された「5時間」の法定上限', desc: '魔法省の神秘部が厳重に管理する逆転時計は、1回転につき1時間過去へ戻れますが、安全に遡れる限界は法律で「5時間」までと定められています。それ以上過去へ戻ると術者の肉体や時間の流れに深刻な破綻が生じるため厳しく制限されています。' },
                en: { title: 'The Five-Hour Statutory Limit on Time-Turners', desc: 'Regulated by the Department of Mysteries, each turn of a Time-Turner sends the user back one hour, with five hours strictly mandated as the maximum safe limit to prevent catastrophic harm to the traveler or timeline.' }
            },
            polyjuice: {
                tag: '03 // POLYJUICE BAN',
                svg: `<svg viewBox="0 0 400 400"><circle cx="170" cy="200" r="65" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><circle cx="230" cy="200" r="65" fill="none" stroke="#fff0c2" stroke-width="1.3"/></svg>`,
                ja: { title: 'ポリジュース薬の厳格な規制と使用禁忌の対象', desc: 'ポリジュース薬は人間同士の変身専用として厳しく規制されており、動物の体毛を混ぜると半獣化して自然には元に戻れなくなります。また、すでに亡くなった人物や赤ん坊への変身、さらには巨人など人間以外の種族への使用も禁じられています。' },
                en: { title: 'Strict Restrictions & Taboos of Polyjuice Potion', desc: 'Polyjuice Potion is strictly for human-to-human transformations; adding animal hair causes partial transformation that cannot reverse itself, and it cannot be used to mimic the deceased, infants, or non-human species.' }
            },
            felix: {
                tag: '04 // FELIX FELICIS BAN',
                svg: `<svg viewBox="0 0 400 400"><path d="M185 95 L215 95 L215 135 L245 275 L155 275 L185 135 Z" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><circle cx="200" cy="225" r="18" fill="none" stroke="#fff0c2" stroke-width="1.3"/></svg>`,
                ja: { title: '幸運の液体「フェリックス・フェリシス」の競技・試験禁止令', desc: '飲むとあらゆる行動が成功へ導かれるフェリックス・フェリシスは、公平性を保つためクィディッチ公式戦・OWLやNEWT試験・選挙などでの使用が法律で固く禁じられています。また過剰摂取するとめまいや無謀な自信過剰を招き、大量に飲むと猛毒に変わります。' },
                en: { title: 'Why Felix Felicis Is Banned in Exams & Quidditch', desc: 'Because Felix Felicis guides the drinker to success, its use is strictly prohibited in organized events such as Quidditch matches, exams, and elections. Overuse also causes dangerous overconfidence and becomes toxic in large quantities.' }
            },
            beast_billywig: {
                tag: 'CLASS // XXX',
                svg: `<svg viewBox="0 0 400 400"><ellipse cx="200" cy="195" rx="22" ry="48" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><path d="M178 175 Q125 135 145 195 M222 175 Q275 135 255 195" fill="none" stroke="#fff0c2" stroke-width="1.2"/><line x1="200" y1="243" x2="200" y2="295" stroke="#fff0c2" stroke-width="1.4"/></svg>`,
                ja: { title: 'ビリーウィグに刺されると「浮遊して多幸感に包まれる」仕組み', desc: 'オーストラリア原産の鮮やかなサファイアブルーの虫ビリーウィグは、頭に生えた翼を高速回転させて飛ぶため気づかれにくく、お尻の長い針で刺されるとめまいと強い多幸感に襲われ、数日間宙に浮いてしまいます。乾燥させた針はハニーデュークスの人気菓子「フィズィング・ウィズビー」の原料にも使われています。' },
                en: { title: 'Why a Billywig Sting Causes Giddiness & Levitation', desc: 'Native to Australia, the sapphire-blue Billywig flies so fast it is rarely noticed before stinging—inducing giddiness followed by days of levitation. Dried Billywig stings are also a key ingredient in Honeydukes’ popular Fizzing Whizzbees.' }
            },
            prop_wands: {
                tag: 'ARTIFACT // 01',
                svg: `<svg viewBox="0 0 400 400"><path d="M80 280 L320 120" stroke="#cfd4dc" stroke-width="2.5"/><path d="M80 120 L320 280" stroke="rgba(207,212,220,0.3)" stroke-width="1" stroke-dasharray="4 4"/><circle cx="200" cy="200" r="5" fill="#fff0c2"/></svg>`,
                ja: { title: '世界に一本も同じものがない杖', desc: '映画シリーズのために制作された杖は数千本に及びますが、主要キャラクターの杖は一本ずつ手作業で彫刻され、同じデザインのものは二つと存在しません。ダニエル・ラドクリフは撮影中のアクションで約80本の杖を折ったとされています。' },
                en: { title: 'No Two Wands Alike', desc: 'Thousands of wands were created for the film series, yet every hero wand was uniquely hand-carved with no duplicates in design. Daniel Radcliffe reportedly broke around 80 wands during filming.' }
            },
            prop_hall: {
                tag: 'ARCHITECTURE // 02',
                svg: `<svg viewBox="0 0 400 400"><rect x="145" y="150" width="14" height="90" fill="none" stroke="#cfd4dc" stroke-width="1.2"/><path d="M152 122 Q158 136 152 144 Q146 136 152 122 Z" fill="#fff0c2"/><rect x="240" y="120" width="14" height="90" fill="none" stroke="#cfd4dc" stroke-width="1.2"/><path d="M247 92 Q253 106 247 114 Q241 106 247 92 Z" fill="#fff0c2"/></svg>`,
                ja: { title: '本物の石材と浮遊する蝋燭', desc: 'ホグワーツ大広間の床は、映画のセットでありながら本物のヨークストーン（英国産の硬質な砂岩）が敷き詰められています。初期の撮影では天井から本物の火を灯した蝋燭をワイヤーで吊るしていましたが、熱でワイヤーが切れて落下したため、後にCGに切り替わりました。' },
                en: { title: 'Real Yorkstone & Floating Candles', desc: 'The Great Hall floor was paved with real Yorkstone. Initially, real lit candles were suspended by wires until heat snapped them, prompting a switch to CGI.' }
            },
            prop_coins: {
                tag: 'PROP DESIGN // 03',
                svg: `<svg viewBox="0 0 400 400"><circle cx="176" cy="214" r="68" fill="none" stroke="rgba(207,212,220,0.35)" stroke-width="1.2"/><circle cx="222" cy="188" r="68" fill="#09090a" stroke="#cfd4dc" stroke-width="1.4"/><polygon points="222,146 258,210 186,210" fill="none" stroke="rgba(255,240,194,0.55)" stroke-width="1"/></svg>`,
                ja: { title: '一から鋳造された魔法界の通貨', desc: 'グリンゴッツ魔法銀行のシーンに登場するガリオン金貨・シックル銀貨・クヌート銅貨は、すべてデザイナーが独自の紋章を描き起こし、金属で実際に鋳造したものです。ヘレナ・ボナム＝カーター（ベラトリックス役）は撮影の記念に数枚を持ち帰ったと言われています。' },
                en: { title: 'Minting Wizarding Currency', desc: 'Galleons, Sickles, and Knuts were custom-designed with original crests and minted from real metal for the Gringotts scenes.' }
            },
            prop_castle: {
                tag: 'MINIATURE // 04',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,66 172,162 228,162" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><rect x="176" y="162" width="48" height="148" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.2"/><rect x="197" y="182" width="6" height="14" fill="#fff0c2"/><line x1="105" y1="310" x2="295" y2="310" stroke="#cfd4dc" stroke-width="1.3"/></svg>`,
                ja: { title: '86人の職人が組んだホグワーツ城模型', desc: '外観の空撮シーンに使われた24分の1スケールのホグワーツ城模型は、86人のアーティストと職人が約7ヶ月をかけて制作しました。300以上の光ファイバーが仕込まれ、窓の灯りが一つずつ点滅する仕組みになっています。' },
                en: { title: 'The 1:24 Scale Hogwarts Model', desc: 'Built by 86 artists over seven months for exterior shots, the 1:24 scale Hogwarts miniature features over 300 fiber-optic lights to simulate flickering lanterns inside the windows.' }
            },
            prop_potions: {
                tag: 'SET DRESSING // 05',
                svg: `<svg viewBox="0 0 400 400"><rect x="176" y="98" width="48" height="24" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><path d="M166 142 L234 142 L252 308 L148 308 Z" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><path d="M153 262 Q200 254 247 262" fill="none" stroke="rgba(255,240,194,0.65)" stroke-width="1.2"/></svg>`,
                ja: { title: '手書きラベルが貼られた約1000本の薬瓶', desc: 'スネイプ先生の魔法薬学の教室の棚を埋め尽くす約1,000本のガラス瓶には、すべて美術スタッフが手書きでデザインした架空の薬草・鉱物ラベルが貼られ、中には焼き骨や乾燥ハーブが実際に詰められています。' },
                en: { title: 'Hand-Labeled Potion Jars', desc: 'Nearly 1,000 glass jars lining the Potions classroom shelves were individually filled with dried herbs and baked bones, each bearing a custom hand-lettered label.' }
            },
            prop_dress: {
                tag: 'COSTUME DESIGN // 06',
                svg: `<svg viewBox="0 0 400 400"><path d="M175 110 L225 110 L212 165 L268 310 L132 310 L188 165 Z" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><path d="M168 215 Q200 228 232 215" fill="none" stroke="rgba(255,240,194,0.55)" stroke-width="1.1"/></svg>`,
                ja: { title: '青い背景に映えるようピンクに変更されたドレス', desc: '原作小説ではハーマイオニーのクリスマス舞踏会のドレスは「ツルニチニチソウの青」ですが、映画ではセット全体の照明が氷のように青いトーンで統一されていたため、画面の中で埋もれないよう衣装デザイナーの判断で華やかなピンクグラデーションに変更されました。' },
                en: { title: 'Why Hermione’s Gown Changed from Blue to Pink', desc: 'Though described as periwinkle blue in the book, costume designer Jany Temime changed Hermione’s Yule Ball gown to layered pink chiffon so she would stand out vividly against the icy blue lighting of the Great Hall set.' }
            },
            prop_crew: {
                tag: 'FINE ART // 07',
                svg: `<svg viewBox="0 0 400 400"><rect x="115" y="75" width="170" height="250" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><circle cx="200" cy="160" r="28" fill="none" stroke="#fff0c2" stroke-width="1.2"/><path d="M152 275 C158 225, 242 225, 248 275" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.2"/></svg>`,
                ja: { title: '校長室の肖像画に描かれた制作スタッフたち', desc: 'ダンブルドアの校長室やホグワーツの階段に飾られている数多くの歴代魔法使いの肖像画は、美術部門の画家たちがプロデューサーや監督、スタッフたちの顔をモデルにしてルネサンス絵画風に描き起こしたものです。' },
                en: { title: 'Filmmakers Immortalized in Headmaster Portraits', desc: 'Many of the historic witches and wizards hanging in Dumbledore’s office and along the Grand Staircase were oil-painted in Renaissance style using the faces of the film’s producers, directors, and crew members as models.' }
            },
            prop_prophet: {
                tag: 'GRAPHIC DESIGN // 08',
                svg: `<svg viewBox="0 0 400 400"><rect x="110" y="75" width="180" height="250" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><line x1="130" y1="110" x2="270" y2="110" stroke="#fff0c2" stroke-width="1.5"/><rect x="130" y="130" width="65" height="75" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1"/></svg>`,
                ja: { title: '一瞬しか映らない記事まで書き下ろされた日刊予言者新聞', desc: '映画の中で数秒しか映らない「日刊予言者新聞」や「ザ・クィブラー」の紙面も、グラフィックデザインチームが架空のコラムや広告まで一字一句すべて書き下ろして印刷しています。さらに記事内の動く写真のためだけに、俳優たちが専用の短い演技を撮影していました。' },
                en: { title: 'Fully Written Articles Inside the Daily Prophet', desc: 'Even when shown for mere seconds on screen, every issue of the Daily Prophet and The Quibbler was printed with fully written articles and advertisements, while actors filmed bespoke mini-scenes solely for the moving photographs.' }
            },
            prop_sweets: {
                tag: 'PACKAGING // 09',
                svg: `<svg viewBox="0 0 400 400"><polygon points="200,85 285,155 255,285 145,285 115,155" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><polygon points="200,120 250,165 232,255 168,255 150,165" fill="none" stroke="rgba(255,240,194,0.5)" stroke-width="1"/></svg>`,
                ja: { title: '成分表示まで作り込まれたハニーデュークスのお菓子', desc: 'ホグズミード村のお菓子屋「ハニーデュークス」の店内を埋め尽くす瓶や箱のために、デザインチームは200種類以上のオリジナルパッケージを制作しました。蛙チョコレートや百味ビーンズだけでなく、背景の棚に並ぶ小さな箱のすべてに架空の魔法成分表示が印刷されています。' },
                en: { title: 'Over 200 Custom Packages for Honeydukes', desc: 'Graphic designers created over 200 unique packaging designs for Honeydukes sweetshop, complete with whimsical magical ingredient lists printed even on tiny boxes sitting on background shelves.' }
            },
            prop_tableware: {
                tag: 'METALWORK // 10',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="95" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><circle cx="200" cy="200" r="68" fill="none" stroke="rgba(255,240,194,0.5)" stroke-width="1"/></svg>`,
                ja: { title: '紋章が刻印された本物の真鍮・銀メッキ食器', desc: 'ホグワーツ大広間のテーブルに並ぶ数千枚の皿やゴブレットは、プラスチックではなく小道具部門が特別に発注した本物の真鍮・銀メッキ製品で、すべてにホグワーツの校章が刻印されています。' },
                en: { title: 'Custom-Stamped Metal Tableware in the Great Hall', desc: 'Rather than plastic props, thousands of plates and goblets in the Great Hall were custom-made from real brass and silver plate, each stamped with the Hogwarts crest.' }
            },
            prop_buckbeak: {
                tag: 'CREATURE FX // 11',
                svg: `<svg viewBox="0 0 400 400"><path d="M110 240 Q180 120 290 150 Q230 205 260 270 Q185 235 110 240 Z" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><line x1="150" y1="215" x2="245" y2="175" stroke="#fff0c2" stroke-width="1"/></svg>`,
                ja: { title: '羽毛を1本ずつ手植えしたバックビークの模型', desc: 'ヒッポグリフのバックビークはCGだけでなく実物大の精巧なロボット模型も3体制作され、造形スタッフが本物の鳥の羽毛を1本ずつ手作業で接着して、皮膚の質感や呼吸の動きまで再現しました。' },
                en: { title: 'Hand-Glued Feathers on the Buckbeak Animatronic', desc: 'Alongside CGI, three life-size animatronic models of Buckbeak were built, with artists painstakingly gluing individual real feathers one by one to simulate natural breathing and movement.' }
            },
            prop_mural: {
                tag: 'SCENIC ART // 12',
                svg: `<svg viewBox="0 0 400 400"><rect x="95" y="85" width="210" height="230" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><path d="M200 295 L200 185 M200 220 L145 155 M200 205 L255 145" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: '3ヶ月かけて壁に直接手描きされたブラック家の家系図', desc: 'ブラック家の屋敷の広間を覆う巨大な家系図の壁画は印刷物ではなく、数人の美術アーティストが約3ヶ月かけて壁面へ直接手描きし、70以上の名前と紋章を一つずつ描き込んだものです。' },
                en: { title: 'Hand-Painting the Black Family Tapestry Mural', desc: 'Rather than printed wallpaper, scenic artists spent three months hand-painting the massive Black family tree directly onto the Grimmauld Place set walls, detailing over 70 names and crests.' }
            },
            prop_sound: {
                tag: 'SOUND DESIGN // 13',
                svg: `<svg viewBox="0 0 400 400"><path d="M110 200 Q140 130 170 200 T230 200 T290 200" fill="none" stroke="#fff0c2" stroke-width="1.4"/></svg>`,
                ja: { title: '氷の軋みや動物の声から作られた魔法の音響', desc: '魔法生物の鳴き声や呪文の効果音はすべて現実の音を加工して作られており、例えばディメンターが近づく不気味な冷気音は、ドライアイスを金属板に押し当てたときの軋み音を録音したものです。' },
                en: { title: 'Creating Magical Creature Sounds from Ice & Animals', desc: 'Sound designers built wizarding audio from real-world recordings—for instance, the chilling presence of Dementors was crafted by pressing dry ice against metal sheets.' }
            },
            prop_orrery: {
                tag: 'MECHANICS // 14',
                svg: `<svg viewBox="0 0 400 400"><circle cx="200" cy="200" r="105" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><circle cx="200" cy="200" r="65" fill="none" stroke="rgba(207,212,220,0.4)"/><circle cx="265" cy="200" r="8" fill="#fff0c2"/><circle cx="155" cy="155" r="5" fill="#cfd4dc"/></svg>`,
                ja: { title: '実際に歯車が噛み合って動く校長室の天体儀', desc: 'ダンブルドアの校長室に飾られている真鍮製の天体儀や銀色の観測機器は単なる飾りではなく、専門の時計職人が設計し、内部の歯車が噛み合って実際に回転する精密機械として制作されました。' },
                en: { title: 'Working Clockwork Instruments in Dumbledore’s Office', desc: 'The brass orreries and silver instruments filling Dumbledore’s office were engineered by clockmakers with interlocking gears that genuinely rotated during filming.' }
            },
            prop_books: {
                tag: 'BOOKBINDING // 15',
                svg: `<svg viewBox="0 0 400 400"><rect x="130" y="85" width="140" height="230" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><line x1="152" y1="85" x2="152" y2="315" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: '大量の電話帳を改装して作られた魔導書', desc: 'ホグワーツ図書館やダンブルドアの校長室の棚を埋め尽くす数千冊の分厚い古書は、廃棄された電話帳を大量に仕入れ、革や布で装丁し直して金箔タイトルを刻印したものです。' },
                en: { title: 'Thousands of Phone Books Rebound as Spellbooks', desc: 'To fill the towering shelves of the Hogwarts library and Headmaster’s office, prop makers rebound thousands of discarded telephone directories in aged leather and gold leaf.' }
            },
            prop_uniform: {
                tag: 'WARDROBE // 16',
                svg: `<svg viewBox="0 0 400 400"><polygon points="150,95 250,95 275,305 125,305" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><line x1="200" y1="95" x2="200" y2="305" stroke="rgba(255,240,194,0.5)" stroke-width="1.1"/></svg>`,
                ja: { title: 'シリーズ後半に向けて少しずつ色褪せさせた制服', desc: '物語がシリアスになる後半作品に向けて、衣装デザイナーはホグワーツの制服の黒や寮のネクタイの色彩を作品ごとに段階的にくすませ、成長と時代の緊迫感を視覚的に表現しました。' },
                en: { title: 'Gradually Fading Hogwarts Uniforms Across Films', desc: 'As the story grew darker in later installments, costume designers subtly muted the blacks and house colors of the Hogwarts uniforms film by film to mirror the maturing tone.' }
            },
            prop_voldemort: {
                tag: 'WARDROBE // 17',
                svg: `<svg viewBox="0 0 400 400"><path d="M145 95 L255 95 L285 305 L115 305 Z" fill="none" stroke="rgba(207,212,220,0.45)" stroke-width="1.2"/><path d="M165 145 L235 145 L255 305 L145 305 Z" fill="none" stroke="#fff0c2" stroke-width="1"/></svg>`,
                ja: { title: '分霊箱が壊れるたびに少しずつ色褪せていったヴォルデモートの衣装', desc: '衣装デザイナーのジェイニー・テマイムは、ヴォルデモート卿が身に纏う黒いシルクのローブを7層の薄い生地で構成し、ハリーたちが分霊箱を一つ破壊するたびにローブの色味を少しずつ薄く色褪せさせることで、彼の魂と生命力が削られていく様子を視覚的に表現しました。' },
                en: { title: 'How Voldemort’s Robes Faded as Horcruxes Were Destroyed', desc: 'Costume designer Jany Temime crafted Voldemort’s robes from seven layers of fine silk and subtly faded their color each time a Horcrux was destroyed, visually mirroring his weakening soul.' }
            },
            prop_glasses: {
                tag: 'EYEWEAR // 18',
                svg: `<svg viewBox="0 0 400 400"><circle cx="152" cy="200" r="38" fill="none" stroke="#cfd4dc" stroke-width="1.5"/><circle cx="248" cy="200" r="38" fill="none" stroke="#cfd4dc" stroke-width="1.5"/><line x1="190" y1="200" x2="210" y2="200" stroke="#fff0c2" stroke-width="1.5"/></svg>`,
                ja: { title: '撮影中に160本以上作られたハリーの丸眼鏡', desc: 'ハリーのトレードマークである丸眼鏡は、アクションシーンでの破損や照明の反射を防ぐためのレンズなしフレームも含め、シリーズ全作を通じてダニエル・ラドクリフ専用に160本以上が特注で制作されました。' },
                en: { title: 'Over 160 Pairs of Harry’s Round Glasses', desc: 'Accounting for action stunts and lensless frames used to prevent studio light glare, prop makers custom-built over 160 pairs of iconic round glasses for Daniel Radcliffe across the eight films.' }
            },
            prop_cars: {
                tag: 'VEHICLES // 19',
                svg: `<svg viewBox="0 0 400 400"><rect x="115" y="165" width="170" height="75" fill="none" stroke="#cfd4dc" stroke-width="1.4"/><polygon points="145,165 165,125 235,125 255,165" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><circle cx="155" cy="245" r="16" fill="none" stroke="#fff0c2"/><circle cx="245" cy="245" r="16" fill="none" stroke="#fff0c2"/></svg>`,
                ja: { title: '暴れ柳のシーンのために14台破壊された空飛ぶフォード・アングリア', desc: '『秘密の部屋』で空飛ぶ車フォード・アングリアが暴れ柳に叩きつけられるシーンでは、衝突の段階ごとに凹み具合を変えた実車14台が用意され、撮影で次々と破壊されました。' },
                en: { title: 'Fourteen Ford Anglias Used for the Whomping Willow', desc: 'For the sequence where the flying Ford Anglia crashes into the Whomping Willow in Chamber of Secrets, the production purchased and systematically battered 14 real cars to show progressive stages of damage.' }
            },
            prop_tutor: {
                tag: 'ON SET // 20',
                svg: `<svg viewBox="0 0 400 400"><polygon points="110,250 200,265 290,250 275,155 200,170 125,155" fill="none" stroke="#cfd4dc" stroke-width="1.3"/><line x1="200" y1="170" x2="200" y2="265" stroke="#fff0c2" stroke-width="1.2"/></svg>`,
                ja: { title: '本当に宿題をしながら撮影された大広間の勉強シーン', desc: '子役たちの学業時間を確保するため、大広間でハリーやロンたちが羊皮紙に羽根ペンで勉強しているシーンの多くは、実際にその日の学校の宿題を机に広げて解きながら撮影されていました。' },
                en: { title: 'Actors Doing Real Schoolwork in Great Hall Scenes', desc: 'To help the young cast keep up with their mandatory tutoring hours, scenes showing students studying in the Great Hall were often filmed while the actors actually completed their real school homework on set.' }
            }
        };
        const sectionGroups = [
            ['wand','portrait','platform','dementor','seven','gamp','squib','animagus','tapestry','vow','elves','muggleborn','patronus','hatstall','obscurus','ghosts'],
            ['story_newt','story_prince','story_ariana','story_peter','fb_credence','fb_queenie','fb_jacob','fb_flamel'],
            ['trace','timeturner','polyjuice','felix','bloodpact','rappaport','portkey','azkaban','expulsion','unforgivable','breeding','secrecy'],
            ['beast_xxxxx','beast_niffler','beast_bowtruckle','beast_thunderbird','beast_occamy','beast_demiguise','beast_zouwu','beast_erumpent','beast_swooping','beast_thestral','beast_phoenix','beast_billywig'],
            ['prop_wands','prop_hall','prop_coins','prop_castle','prop_potions','prop_dress','prop_crew','prop_prophet','prop_sweets','prop_tableware','prop_buckbeak','prop_mural','prop_sound','prop_orrery','prop_books','prop_uniform','prop_voldemort','prop_glasses','prop_cars','prop_tutor']
        ];
        let currentGroup = [];

        const modal = document.getElementById('detailModal'), modalVisual = document.getElementById('modalVisual'), modalTag = document.getElementById('modalTag'), modalTitle = document.getElementById('modalTitle'), modalDesc = document.getElementById('modalDesc'), btnPrev = document.getElementById('modalPrev'), btnNext = document.getElementById('modalNext');
        [modalVisual, modalTag, modalTitle, modalDesc].forEach(el => el.classList.add('modal-fade'));

        function renderModalContent(idx) {
            activeIndex = idx;
            const item = archiveData[currentGroup[idx]];
            modalVisual.innerHTML = item.svg;
            modalTag.textContent = item.tag;
            modalTitle.textContent = item[currentLang].title;
            modalDesc.textContent = item[currentLang].desc;
            document.getElementById('modalCounter').textContent = `${String(idx + 1).padStart(2, '0')} / ${String(currentGroup.length).padStart(2, '0')}`;
            btnPrev.disabled = (idx === 0);
            btnNext.disabled = (idx === currentGroup.length - 1);
        }

        function openModalByIndex(idx, direction = 0) {
            if (idx < 0 || idx >= currentGroup.length) return;
            if (!modal.classList.contains('open') || direction === 0) {
                renderModalContent(idx);
                modal.classList.add('open');
                return;
            }
            const targets = [modalVisual, modalTag, modalTitle, modalDesc];
            targets.forEach(el => {
                el.style.setProperty('--slide-dir', `${direction * -10}px`);
                el.classList.add('switching');
            });
            setTimeout(() => {
                renderModalContent(idx);
                targets.forEach(el => el.style.setProperty('--slide-dir', `${direction * 10}px`));
                requestAnimationFrame(() => targets.forEach(el => el.classList.remove('switching')));
            }, 180);
        }

        function closeModal() {
            if (activeIndex !== -1 && currentGroup[activeIndex]) {
                const targetEl = document.querySelector(`[data-id="${currentGroup[activeIndex]}"]`);
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'auto', block: 'center' });
                    targetEl.classList.remove('just-viewed');
                    void targetEl.offsetWidth;
                    targetEl.classList.add('just-viewed');
                }
            }
            modal.classList.remove('open');
            activeIndex = -1;
        }

        document.querySelectorAll('[data-id]').forEach(el => el.addEventListener('click', () => {
            const id = el.dataset.id;
            const foundGroup = sectionGroups.find(g => g.includes(id));
            if (foundGroup) {
                currentGroup = foundGroup;
                openModalByIndex(currentGroup.indexOf(id), 0);
            }
        }));
        document.getElementById('modalClose').addEventListener('click', closeModal);
        btnPrev.addEventListener('click', () => openModalByIndex(activeIndex - 1, -1));
        btnNext.addEventListener('click', () => openModalByIndex(activeIndex + 1, 1));
        window.addEventListener('keydown', (e) => {
            if (activeIndex === -1) return;
            if (e.key === 'Escape') closeModal();
            if (e.key === 'ArrowLeft' && activeIndex > 0) openModalByIndex(activeIndex - 1, -1);
            if (e.key === 'ArrowRight' && activeIndex < currentGroup.length - 1) openModalByIndex(activeIndex + 1, 1);
        });

        let mouseX = -500, mouseY = -500, currentR = 95, targetR = 95, currentJX = 0, targetJX = 0, currentJY = 0, targetJY = 0;
        let marauderActive = false, lastFootX = 0, lastFootY = 0, isLeftFoot = true;
        const chromeTexts = document.querySelectorAll('.chrome-text'), torchTexts = document.querySelectorAll('.torch-text');

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX; mouseY = e.clientY;
            if (!marauderActive) return;
            const dx = e.pageX - lastFootX, dy = e.pageY - lastFootY;
            if (Math.hypot(dx, dy) > 46) {
                const angle = Math.atan2(dy, dx) * (180 / Math.PI) + 90, offset = isLeftFoot ? -7 : 7, rad = (angle * Math.PI) / 180;
                const step = document.createElement('div'); step.className = 'ink-footprint';
                step.style.left = `${e.pageX + Math.cos(rad) * offset}px`; step.style.top = `${e.pageY + Math.sin(rad) * offset}px`; step.style.setProperty('--rot', `${angle}deg`);
                step.innerHTML = `<svg viewBox="0 0 24 48" width="13" height="26" style="transform:scaleX(${isLeftFoot ? '1' : '-1'});"><path d="M12 3 C7 3, 5 11, 6 20 C7 25, 16 25, 17 20 C18 11, 17 3, 12 3 Z" fill="#1f1108"/><path d="M7 31 C6 38, 8 44, 12 44 C15 44, 17 38, 16 31 Z" fill="#1f1108"/></svg>`;
                document.body.appendChild(step); setTimeout(() => step.remove(), 1100);
                lastFootX = e.pageX; lastFootY = e.pageY; isLeftFoot = !isLeftFoot;
            }
        });

        function animateTorch() {
            if (!marauderActive) {
                if (Math.random() < 0.15) { targetR = 95 + (Math.random() - 0.45) * 32; targetJX = (Math.random() - 0.5) * 14; targetJY = (Math.random() - 0.5) * 9; }
                currentR += (targetR - currentR) * 0.18; currentJX += (targetJX - currentJX) * 0.22; currentJY += (targetJY - currentJY) * 0.22;
                const shadowX = (0.5 - mouseX / window.innerWidth) * 14, shadowY = (0.5 - mouseY / window.innerHeight) * 14 + 5;
                chromeTexts.forEach(t => { const r = t.getBoundingClientRect(); t.style.setProperty('--torch-x', `${mouseX - r.left + currentJX}px`); t.style.setProperty('--torch-y', `${mouseY - r.top + currentJY}px`); t.style.setProperty('--torch-r', `${currentR + 15}px`); t.style.setProperty('--shadow-x', `${shadowX}px`); t.style.setProperty('--shadow-y', `${shadowY}px`); });
                torchTexts.forEach(t => { const r = t.getBoundingClientRect(); t.style.setProperty('--torch-x', `${mouseX - r.left + currentJX}px`); t.style.setProperty('--torch-y', `${mouseY - r.top + currentJY}px`); t.style.setProperty('--torch-r', `${currentR}px`); });
            }
            requestAnimationFrame(animateTorch);
        }
        requestAnimationFrame(animateTorch);

        const toggleBtn = document.getElementById('settingsToggle'), panel = document.getElementById('settingsPanel');
        toggleBtn.addEventListener('click', (e) => { e.stopPropagation(); panel.classList.toggle('open'); });
        document.addEventListener('click', () => panel.classList.remove('open'));
        panel.addEventListener('click', (e) => e.stopPropagation());

        document.querySelectorAll('.lang-btn[data-lang]').forEach(btn => btn.addEventListener('click', () => {
            currentLang = btn.dataset.lang; document.querySelectorAll('.lang-btn[data-lang]').forEach(b => b.classList.remove('active')); btn.classList.add('active');
            document.querySelectorAll('[data-ja]').forEach(el => { el.innerHTML = el.dataset[currentLang]; });
            if (activeIndex !== -1) renderModalContent(activeIndex);
        }));

        document.querySelectorAll('.house-btn').forEach(btn => btn.addEventListener('click', () => {
            document.querySelectorAll('.house-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active');
            const house = btn.dataset.house; if (house === 'silver') document.documentElement.removeAttribute('data-house'); else document.documentElement.setAttribute('data-house', house);
        }));

        const marauderBtn = document.getElementById('marauderToggle');
        if (marauderBtn) {
            marauderBtn.addEventListener('click', () => {
                marauderActive = !marauderActive;
                document.body.classList.toggle('marauder-mode', marauderActive);
                marauderBtn.classList.toggle('active', marauderActive);
                marauderBtn.textContent = marauderActive ? 'ON — MISCHIEF MANAGED' : 'OFF — PARCHMENT';
            });
        }

        const backToTopBtn = document.getElementById('backToTop');
        if (backToTopBtn) {
            window.addEventListener('scroll', () => { backToTopBtn.classList.toggle('visible', window.scrollY > 360); });
            backToTopBtn.addEventListener('click', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        }
    </script>
</body>
</html>
