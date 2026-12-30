<?php $themeDefault = $defaultTheme ?? 'dark'; ?>
<style id="site-theme-css">
/* ============================================================
   Global light / dark theme layer
   - html[data-theme="light"|"dark"] is set before first paint
   - Existing dark designs become light via scoped overrides
   - Existing light public pages become dark via body.bg-body-bg scope
   ============================================================ */
html[data-theme="light"]{background-color:#f8fafc!important;color-scheme:light}
html[data-theme="dark"]{color-scheme:dark}
html[data-theme="light"] body.light-mode[data-layout="dash1"]{--bg:#f3f6fb;--c1:#ffffff;--c2:#f8fafc;--c3:#eef2f7;--bd:#e2e8f0;--bd2:#cbd5e1;--txt:#0f172a;--txt2:#475569;--mu:#64748b}

/* ---------- Floating theme tab (fixed at right edge, 70% down) ---------- */
.theme-fab{position:fixed;top:70%;right:0;transform:translateY(-50%);z-index:9990;width:40px;height:46px;display:flex;align-items:center;justify-content:center;border-radius:14px 0 0 14px;border:1px solid rgba(148,163,184,.28);border-right:0;background:#161616;color:#f5c542;font-size:.95rem;line-height:1;cursor:pointer;box-shadow:-4px 6px 20px rgba(0,0,0,.28);transition:width .18s ease,background .2s ease,color .2s ease,box-shadow .2s ease;-webkit-tap-highlight-color:transparent}
.theme-fab:hover,.theme-fab:focus-visible{width:46px;outline:none;box-shadow:-5px 8px 24px rgba(0,0,0,.36)}
.theme-fab:focus-visible{box-shadow:0 0 0 3px rgba(74,108,247,.45)}
html[data-theme="light"] .theme-fab{background:#ffffff;color:#d97706;border-color:#e2e8f0;box-shadow:-4px 6px 20px rgba(15,23,42,.14)}
.theme-fab [data-theme-icon]{display:none;pointer-events:none}
html[data-theme="dark"] .theme-fab [data-theme-icon="sun"]{display:block}
html[data-theme="light"] .theme-fab [data-theme-icon="moon"]{display:block}

/* ---------- Semantic surface / content tokens in LIGHT mode ---------- */
html[data-theme="light"] [class~="bg-surface-base"]{background-color:#f8fafc!important}
html[data-theme="light"] [class~="bg-surface-raised"]{background-color:#ffffff!important}
html[data-theme="light"] [class~="bg-surface-card"]{background-color:#ffffff!important}
html[data-theme="light"] [class~="bg-surface-deep"]{background-color:#eef2f7!important}
html[data-theme="light"] [class~="bg-surface-overlay"]{background-color:#f8fafc!important}
html[data-theme="light"] [class~="bg-surface-border"]{background-color:#e2e8f0!important}
html[data-theme="light"] [class~="bg-body-bg"]{background-color:#f8fafc!important}
html[data-theme="light"] [class~="hover:bg-surface-overlay"]:hover,
html[data-theme="light"] [class~="hover:bg-surface-card"]:hover,
html[data-theme="light"] [class~="hover:bg-body-bg"]:hover{background-color:#f1f5f9!important}
html[data-theme="light"] [class~="hover:bg-surface-raised"]:hover{background-color:#ffffff!important}
html[data-theme="light"] [class~="hover:bg-body-bg/50"]:hover{background-color:rgba(248,250,252,.6)!important}

html[data-theme="light"] [class~="text-content-primary"]{color:#0f172a!important}
html[data-theme="light"] [class~="text-content-secondary"]{color:#475569!important}
html[data-theme="light"] [class~="text-content-tertiary"],
html[data-theme="light"] [class~="text-content-muted"]{color:#64748b!important}
html[data-theme="light"] [class~="text-body-text"]{color:#0f172a!important}
html[data-theme="light"] [class~="text-body-muted"]{color:#64748b!important}
html[data-theme="light"] [class~="text-surface-base"],
html[data-theme="light"] [class~="text-surface-base"] *{color:#ffffff!important}
html[data-theme="light"] [class~="hover:text-content-primary"]:hover,
html[data-theme="light"] [class~="hover:text-body-text"]:hover,
html[data-theme="light"] [class~="hover:text-surface-base"]:hover{color:#0f172a!important}
html[data-theme="light"] [class~="hover:text-content-secondary"]:hover{color:#334155!important}
html[data-theme="light"] [class~="placeholder-content-tertiary"]::placeholder,
html[data-theme="light"] [class~="placeholder-body-muted"]::placeholder{color:#94a3b8!important}

html[data-theme="light"] [class~="border-surface-border"],
html[data-theme="light"] [class~="border-body-border"],
html[data-theme="light"] [class~="border-line"]{border-color:#e2e8f0!important}
html[data-theme="light"] [class~="border-line-strong"]{border-color:#cbd5e1!important}
html[data-theme="light"] [class~="border-line-subtle"]{border-color:#eef2f7!important}
html[data-theme="light"] [class~="hover:border-surface-border-light"]:hover,
html[data-theme="light"] [class~="hover:border-content-primary"]:hover{border-color:#cbd5e1!important}
html[data-theme="light"] [class~="divide-body-border"] > :not([hidden]) ~ :not([hidden]){border-color:#e2e8f0!important}

/* status pastel text gets darker in light mode */
html[data-theme="light"] [class~="text-emerald-300"],
html[data-theme="light"] [class~="text-emerald-400"],
html[data-theme="light"] [class~="text-green-400"]{color:#047857!important}
html[data-theme="light"] [class~="text-red-300"],
html[data-theme="light"] [class~="text-red-400"]{color:#b91c1c!important}
html[data-theme="light"] [class~="text-blue-300"],
html[data-theme="light"] [class~="text-blue-400"]{color:#1d4ed8!important}
html[data-theme="light"] [class~="text-gray-300"]{color:#475569!important}

/* homepage + auth backgrounds */
html[data-theme="light"] #cryptoBg,
html[data-theme="light"] #bgCanvas{display:none!important}
html[data-theme="light"] #mainnav.scrolled{background-color:rgba(255,255,255,.9)!important;border-bottom-color:rgba(15,23,42,.08)!important}
html[data-theme="light"] .mkttab{color:#64748b!important}
html[data-theme="light"] .mkttab.on{color:#0f172a!important;border-bottom-color:rgb(0 212 154)!important}

/* ---------- LIGHT mode: dashboard (dash1) hard-coded dark utility palette ---------- */
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#111]"]{background-color:#ffffff!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#0d0d0d]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#0a0a0a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#000]"]{background-color:#f8fafc!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#161616]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1a1a1a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#181818]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1e1e1e]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#222]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#252525]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#2a2a2a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#333]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#444]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#555]"]{background-color:#f1f5f9!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#111]"][class~="h-px"]{background-color:#e2e8f0!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1a2a1a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#0d1f12]"]{background-color:#ecfdf5!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1a1a2a]"]{background-color:#eff6ff!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#2a1f0a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1a1500]"]{background-color:#fffbeb!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1a2a2a]"]{background-color:#ecfeff!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#2a1a2a]"]{background-color:#faf5ff!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#1f0d0d]"]{background-color:#fef2f2!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-black"]{background-color:#ffffff!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-black/[.97]"]{background-color:rgba(255,255,255,.97)!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:bg-[#161616]"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:bg-[#1a1a1a]"]:hover{background-color:#f1f5f9!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="active:bg-[#222]"]:active,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="active:bg-[#161616]"]:active{background-color:#e2e8f0!important}

html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#1e1e1e]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#2a2a2a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#222]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#252525]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#333]"]{border-color:#e2e8f0!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#1a1a1a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#111]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#161616]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="border-[#0d0d0d]"]{border-color:#eef2f7!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:border-[#2a2a2a]"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:border-[#333]"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="focus:border-[#2a2a2a]"]:focus{border-color:#cbd5e1!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="divide-[#1e1e1e]"] > :not([hidden]) ~ :not([hidden]),
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="divide-[#1a1a1a]"] > :not([hidden]) ~ :not([hidden]),
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="divide-[#161616]"] > :not([hidden]) ~ :not([hidden]),
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="divide-[#0d0d0d]"] > :not([hidden]) ~ :not([hidden]){border-color:#e5eaf1!important}

html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#444]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#555]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#666]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#777]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#1e1e1e]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#2a2a2a]"]{color:#64748b!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#888]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#999]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#aaa]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#ccc]"]{color:#475569!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#333]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#222]"]{color:#334155!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="placeholder-[#333]"]::placeholder,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="placeholder-[#444]"]::placeholder{color:#94a3b8!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:text-[#aaa]"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:text-[#888]"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:text-[#ccc]"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="group-hover:text-[#aaa]"]:hover{color:#334155!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="group-hover:text-[#4a6cf7]"]:hover{color:#2563eb!important}

/* Neutral white text becomes dark on light surfaces, then is restored on coloured surfaces */
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#fff]"]{color:#0f172a!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="hover:text-white"]:hover,
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"]:hover{color:#0f172a}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"]:hover{color:#0f172a!important}

html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-grn"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-acc"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#00d47c]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#00d49a]"]{color:#059669!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-red2"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#ff4560]"]{color:#dc2626!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-blue2"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#6e8efb]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#4a6cf7]"]{color:#2563eb!important}
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-ylw"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#f5c542]"]{color:#b45309!important}

/* Restore white text on coloured buttons, badges and gradients */
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-primary"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-primary"] [class~="text-[#fff]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#4a6cf7]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#0052FF]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#3B7BFF]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-blue2"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#6e8efb]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#00d47c]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#00d49a]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-grn"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-acc"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#ff4560]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-red2"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-[#f5c542]"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="bg-ylw"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class*="bg-gradient"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class*="bg-gradient"] [class~="text-[#fff]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [style*="linear-gradient"] [class~="text-white"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-primary"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-primary-dark"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-primary-hover"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#4a6cf7]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#0052FF]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#3B7BFF]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-blue2"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#6e8efb]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#00d47c]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#00d49a]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-grn"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-acc"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#ff4560]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-red2"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-[#f5c542]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class~="bg-ylw"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][class*="bg-gradient"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-white"][style*="linear-gradient"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#fff]"][class*="bg-gradient"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#fff]"][class~="bg-[#4a6cf7]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#fff]"][class~="bg-[#ff4560]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#fff]"][class~="bg-[#00d47c]"],
html[data-theme="light"] body.light-mode[data-layout="dash1"] [class~="text-[#fff]"][class~="bg-[#0052FF]"]{color:#ffffff!important}

/* ---------- Semantic tokens on public base pages in DARK mode ---------- */
html[data-theme="dark"] body.bg-body-bg{background-color:#0b0f14!important;color:#e5e7eb!important}
html[data-theme="dark"] body.bg-body-bg [class~="bg-white"]{background-color:#111820!important}
html[data-theme="dark"] body.bg-body-bg [class~="bg-body-bg"]{background-color:#0b0f14!important}
html[data-theme="dark"] body.bg-body-bg [class~="bg-gray-50"],
html[data-theme="dark"] body.bg-body-bg [class~="bg-gray-100"]{background-color:#111820!important}
html[data-theme="dark"] body.bg-body-bg [class~="hover:bg-gray-100"]:hover{background-color:#1e293b!important}
html[data-theme="dark"] body.bg-body-bg [class~="text-body-text"],
html[data-theme="dark"] body.bg-body-bg [class~="text-gray-700"],
html[data-theme="dark"] body.bg-body-bg [class~="text-gray-800"],
html[data-theme="dark"] body.bg-body-bg [class~="text-gray-900"]{color:#f1f5f9!important}
html[data-theme="dark"] body.bg-body-bg [class~="text-body-muted"],
html[data-theme="dark"] body.bg-body-bg [class~="text-gray-500"],
html[data-theme="dark"] body.bg-body-bg [class~="text-gray-600"]{color:#94a3b8!important}
html[data-theme="dark"] body.bg-body-bg [class~="text-gray-300"]{color:#cbd5e1!important}
html[data-theme="dark"] body.bg-body-bg [class~="border-body-border"],
html[data-theme="dark"] body.bg-body-bg [class~="border-gray-200"],
html[data-theme="dark"] body.bg-body-bg [class~="border-gray-300"]{border-color:#243040!important}
html[data-theme="dark"] body.bg-body-bg [class~="bg-green-50"]{background-color:rgba(16,185,129,.12)!important}
html[data-theme="dark"] body.bg-body-bg [class~="border-green-200"]{border-color:rgba(16,185,129,.3)!important}
html[data-theme="dark"] body.bg-body-bg [class~="text-green-700"]{color:#6ee7b7!important}
html[data-theme="dark"] body.bg-body-bg [class~="bg-red-50"]{background-color:rgba(239,68,68,.12)!important}
html[data-theme="dark"] body.bg-body-bg [class~="border-red-200"]{border-color:rgba(239,68,68,.3)!important}
html[data-theme="dark"] body.bg-body-bg [class~="text-red-700"]{color:#fca5a5!important}
</style>
<script id="site-theme-init">
(function () {
  var KEY = 'site-theme';
  var DEFAULT_THEME = <?php echo json_encode($themeDefault, 15, 512) ?>;

  function readTheme() {
    try {
      var saved = localStorage.getItem(KEY);
      if (saved === 'light' || saved === 'dark') return saved;
      var legacy = localStorage.getItem('rwg_theme');
      if (legacy === 'light' || legacy === 'dark') return legacy;
      var admin = localStorage.getItem('admin-dark-mode');
      if (admin === 'true') return 'dark';
      if (admin === 'false') return 'light';
    } catch (e) {}
    return DEFAULT_THEME === 'light' ? 'light' : 'dark';
  }

  var current = readTheme();

  function syncControls(mode) {
    var dark = mode === 'dark';
    var themeToggle = document.getElementById('themeToggle');
    if (themeToggle) themeToggle.classList.toggle('on', dark);
    var themeModeText = document.getElementById('themeModeText');
    if (themeModeText) themeModeText.textContent = dark ? 'Always on' : 'Light mode enabled';
    var buttons = document.querySelectorAll('[data-theme-toggle]');
    for (var i = 0; i < buttons.length; i++) {
      buttons[i].setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
      buttons[i].setAttribute('title', dark ? 'Switch to light mode' : 'Switch to dark mode');
      buttons[i].setAttribute('aria-pressed', dark ? 'true' : 'false');
    }
  }

  function paint(mode, persist) {
    current = mode === 'light' ? 'light' : 'dark';
    var dark = current === 'dark';
    var root = document.documentElement;
    root.setAttribute('data-theme', current);
    root.classList.toggle('dark', dark);
    root.classList.toggle('light', !dark);
    root.style.colorScheme = dark ? 'dark' : 'light';
    if (document.body) document.body.classList.toggle('light-mode', !dark);
    syncControls(current);
    if (persist) {
      try {
        localStorage.setItem(KEY, current);
        localStorage.setItem('rwg_theme', current);
        localStorage.setItem('admin-dark-mode', dark ? 'true' : 'false');
      } catch (e) {}
    }
    return current;
  }

  window.SiteTheme = {
    get: function () { return current; },
    isDark: function () { return current === 'dark'; },
    apply: function (mode) {
      var next = mode === 'light' ? 'light' : 'dark';
      paint(next, true);
      try {
        window.dispatchEvent(new CustomEvent('site-theme-change', { detail: { theme: next, dark: next === 'dark' } }));
      } catch (e) {}
      return next;
    },
    toggle: function () {
      return this.apply(current === 'dark' ? 'light' : 'dark');
    },
    refresh: function () {
      return paint(current, false);
    }
  };

  paint(current, false);
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { paint(current, false); });
  }
})();
</script>
<?php /**PATH /home/bitonomy/public_html/resources/views/partials/theme-head.blade.php ENDPATH**/ ?>