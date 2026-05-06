<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'EvenTech')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg:       #0D0F14;
      --bg2:      #13161E;
      --surface:  #1A1D27;
      --surface2: #21253A;
      --border:   rgba(255,255,255,0.07);
      --gold:     #C8963E;
      --gold-lt:  #E8B86D;
      --gold-dk:  #8A641F;
      --amber:    #F0A500;
      --teal:     #2DD4BF;
      --purple:   #A78BFA;
      --text:     #F0EDE8;
      --text-sub: #9B98A0;
      --red:      #FF5572;
      --green:    #22C55E;
      --radius:   16px;
      --radius-sm:10px;
      --sidebar-w:240px;
      --shadow:   0 20px 40px rgba(0,0,0,0.5);
      --hero-bg: linear-gradient(145deg, #1C1200, #2D1B00, #3D2500);
      --hero-text: rgba(240,237,232,0.65);
      --hero-border: rgba(200,150,62,0.15);
    }
    body.light-mode {
      --bg:       #F8F6F0;
      --bg2:      #FFFFFF;
      --surface:  #FFFFFF;
      --surface2: #F4EFE6;
      --border:   #E8E0D5;
      --gold:     #C8963E;
      --gold-lt:  #D4A84C;
      --gold-dk:  #A67C2E;
      --amber:    #E5A100;
      --teal:     #0F766E;
      --purple:   #7C3AED;
      --text:     #1A1A1A;
      --text-sub: #6B6B6B;
      --red:      #DC2626;
      --green:    #16A34A;
      --shadow:   0 8px 24px rgba(0,0,0,0.06);
      --hero-bg: linear-gradient(145deg, #FEF9F0, #FFF7E6, #FAF0DC);
      --hero-text: #4B5563;
      --hero-border: rgba(184,134,11,0.3);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      min-height: 100vh;
      transition: background 0.3s, color 0.2s;
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: var(--bg2);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      padding: 28px 16px;
      position: fixed;
      top: 0; left: 0;
      z-index: 100;
      transition: background 0.3s, border-color 0.2s;
    }
    .sidebar-logo { display: flex; align-items: center; gap: 10px; padding: 0 8px; margin-bottom: 36px; text-decoration: none; color: inherit; }
    .sidebar-logo .ico { width: 36px; height: 36px; background: linear-gradient(135deg,var(--gold-dk),var(--gold)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .sidebar-logo .name { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 17px; }
    .sidebar-logo .name span { color: var(--gold); }
    .sidebar-label { font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-sub); padding: 0 12px; margin-bottom: 8px; margin-top: 20px; }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); color: var(--text-sub); font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; text-decoration: none; margin-bottom: 2px; }
    .nav-item:hover { background: var(--surface2); color: var(--text); }
    .nav-item.active { background: rgba(200,150,62,0.15); color: var(--gold-lt); }
    .nav-ico { font-size: 16px; width: 20px; text-align: center; }
    .sidebar-bottom { margin-top: auto; }
    .user-chip { display: flex; align-items: center; gap: 10px; padding: 12px; background: var(--surface2); border-radius: var(--radius-sm); border: 1px solid var(--border); transition: background 0.3s; }
    .user-avatar { width: 36px; height: 36px; background: linear-gradient(135deg,var(--gold-dk),var(--gold)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Syne',sans-serif; font-weight: 800; font-size: 14px; color: #fff; flex-shrink: 0; }
    .user-info .uname { font-size: 13px; font-weight: 600; }
    .user-info .urole { font-size: 11px; color: var(--gold); }
    .btn-logout { display: flex; align-items: center; gap: 8px; padding: 10px 12px; border-radius: var(--radius-sm); color: var(--red); font-size: 13px; text-decoration: none; transition: background 0.2s; margin-top: 8px; }
    .btn-logout:hover { background: rgba(255,85,114,0.1); }

    /* Theme Toggle */
    .theme-toggle {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 12px; border-radius: var(--radius-sm);
      color: var(--text-sub); font-size: 14px; font-weight: 500;
      cursor: pointer; transition: all 0.2s; text-decoration: none;
      margin-bottom: 12px; background: none; border: none;
      width: 100%; font-family: 'DM Sans', sans-serif;
    }
    .theme-toggle:hover { background: var(--surface2); color: var(--text); }
    .theme-toggle .toggle-icon { width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .theme-toggle .toggle-icon svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .icon-sun { display: none; }
    .icon-moon { display: block; }
    body.light-mode .icon-sun { display: block; }
    body.light-mode .icon-moon { display: none; }

    /* Main content */
    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      padding: 36px;
    }

    /* Flash messages */
    .flash { display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--radius-sm); font-size: 13px; margin-bottom: 20px; }
    .flash.error   { background: rgba(255,85,114,0.12); border: 1px solid rgba(255,85,114,0.3); color: #FF8EA3; }
    .flash.success { background: rgba(34,197,94,0.12);  border: 1px solid rgba(34,197,94,0.3);  color: #4ADE80; }

    /* Hero banner */
    .hero-banner {
      position: relative;
      background: var(--hero-bg);
      border-radius: var(--radius);
      padding: 40px 48px;
      margin-bottom: 32px;
      overflow: hidden;
      border: 1px solid var(--hero-border);
      transition: background 0.3s, border-color 0.2s;
    }
    .hero-banner::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse 60% 80% at 90% 50%, rgba(45,212,191,0.08) 0%, transparent 70%),
                  radial-gradient(ellipse 50% 60% at 10% 30%, rgba(200,150,62,0.2) 0%, transparent 60%);
    }
    .hero-banner .inner { position: relative; z-index: 1; }
    .hero-tag {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(200,150,62,0.15); border: 1px solid rgba(200,150,62,0.3);
      color: var(--gold-lt); font-size: 11px; font-weight: 500;
      letter-spacing: 1.5px; text-transform: uppercase;
      padding: 5px 12px; border-radius: 100px; margin-bottom: 16px;
    }
    .hero-banner h1 {
      font-family: 'Syne', sans-serif; font-size: 32px; font-weight: 800;
      letter-spacing: -0.5px; margin-bottom: 10px;
    }
    .hero-banner h1 em { font-style: normal; color: var(--gold); }
    .hero-banner p { color: var(--hero-text); font-size: 14px; max-width: 500px; transition: color 0.2s; }

    /* Grid kartu */
    .events-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
    .event-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      transition: transform 0.25s, box-shadow 0.25s, background 0.3s;
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
    }
    .event-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow);
      border-color: rgba(200,150,62,0.2);
    }
    .card-img-wrap {
      position: relative;
      width: 100%;
      padding-top: 125%;
      background: #1e1e2f;
      overflow: hidden;
    }
    .card-img-wrap img {
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .card-badge {
      position: absolute;
      top: 12px; left: 12px;
      background: rgba(0,0,0,0.55);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 100px;
      padding: 4px 10px;
      font-size: 11px; font-weight: 600;
      color: #fff; z-index: 2;
    }
    .card-price-tag {
      position: absolute;
      top: 12px; right: 12px;
      background: rgba(0,0,0,0.55);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 100px;
      padding: 4px 10px;
      font-size: 11px; font-weight: 700;
      z-index: 2;
    }
    .card-price-tag.gratis { color: #4ADE80; }
    .card-price-tag.bayar  { color: #FBBF24; }
    .card-body { padding: 12px; flex: 1; display: flex; flex-direction: column; background: var(--surface); transition: background 0.3s; }
    .card-title { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; line-height: 1.3; margin-bottom: 4px; color: var(--text); }
    .card-meta { display: flex; gap: 8px; font-size: 11px; color: var(--text-sub); margin-bottom: 8px; flex-wrap: wrap; }
    .card-meta span { display: flex; align-items: center; gap: 4px; }
    .kuota-wrap { margin-bottom: 10px; }
    .kuota-label { display: flex; justify-content: space-between; font-size: 11px; color: var(--text-sub); margin-bottom: 4px; }
    .kuota-bar { height: 4px; background: var(--surface2); border-radius: 2px; overflow: hidden; }
    .kuota-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg, var(--gold-dk), var(--gold)); }
    .kuota-fill.full { background: linear-gradient(90deg, var(--red), #FF8EA3); }
    .card-actions { display: flex; gap: 8px; margin-top: auto; }
    .card-btn {
      flex: 1; padding: 8px; border-radius: var(--radius-sm);
      font-family: 'Syne', sans-serif; font-size: 12px; font-weight: 700;
      text-align: center; cursor: pointer; border: none;
      text-decoration: none; transition: all 0.2s; display: inline-block;
    }
    .card-btn.primary { background: linear-gradient(135deg, var(--gold-dk), var(--gold)); color: #fff; }
    .card-btn.primary:hover { opacity: 0.9; transform: translateY(-1px); }
    .card-btn.enrolled { background: rgba(34,197,94,0.12); color: var(--green); border: 1px solid rgba(34,197,94,0.25); cursor: default; }
    .card-btn.full { background: rgba(255,85,114,0.1); color: var(--red); border: 1px solid rgba(255,85,114,0.2); cursor: default; }
    .card-btn.detail { background: var(--surface2); color: var(--text-sub); border: 1px solid var(--border); }
    .card-btn.detail:hover { color: var(--text); }

    /* Filter bar */
    .filter-row { display: flex; gap: 12px; align-items: center; margin-bottom: 28px; flex-wrap: wrap; }
    .search-wrap { position: relative; flex: 1; min-width: 220px; }
    .search-wrap input {
      width: 100%; background: var(--surface); border: 1px solid var(--border);
      border-radius: var(--radius-sm); color: var(--text);
      font-family: 'DM Sans', sans-serif; font-size: 14px;
      padding: 11px 14px 11px 40px; outline: none;
      transition: background 0.3s, border-color 0.2s;
    }
    .search-wrap input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200,150,62,0.12); }
    .search-wrap .ico { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-sub); }
    .filter-chips { display: flex; gap: 8px; flex-wrap: wrap; }
    .chip {
      padding: 8px 16px; border-radius: 100px; font-size: 12px; font-weight: 600;
      border: 1px solid var(--border); background: var(--surface);
      color: var(--text-sub); text-decoration: none; transition: all 0.2s;
    }
    .chip:hover { color: var(--text); border-color: rgba(200,150,62,0.3); }
    .chip.active { background: rgba(200,150,62,0.15); border-color: rgba(200,150,62,0.4); color: var(--gold-lt); }

    @media (max-width: 1100px) { .events-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 900px) { .sidebar { transform: translateX(-100%); } .main { margin-left: 0; padding: 20px 16px; } .events-grid { grid-template-columns: 1fr; } }
  </style>
  @stack('styles')
</head>
<body>

<aside class="sidebar">
  <a class="sidebar-logo" href="/">
    <div class="ico">⚡</div>
    <div class="name">Even<span>Tech</span></div>
  </a>
  <span class="sidebar-label">Navigasi</span>
  <a class="nav-item {{ request()->routeIs('event.index') && !request()->filter ? 'active' : '' }}" href="/">
    <span class="nav-ico">🗓</span> Semua Event
  </a>
  @auth
    <a class="nav-item {{ request()->filter == 'my' ? 'active' : '' }}" href="/?filter=my">
      <span class="nav-ico">🎟</span> Event Saya
    </a>
  @endauth
  @auth
    @if(Auth::user()->isAdmin())
      <span class="sidebar-label">Admin</span>
      <a class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="/admin/dashboard_admin">
        <span class="nav-ico">⚙️</span> Dashboard Admin
      </a>
    @endif
  @endauth

  <!-- Theme Toggle -->
  <button class="theme-toggle" onclick="toggleTheme()" title="Ganti tema">
    <span class="toggle-icon">
      <svg class="icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      <svg class="icon-sun" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="5"/>
        <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
        <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
      </svg>
    </span>
    Tema
  </button>

  <div class="sidebar-bottom">
    @auth
      <div class="user-chip">
        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}</div>
        <div class="user-info">
          <div class="uname">{{ Auth::user()->nama }}</div>
          <div class="urole">{{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}</div>
        </div>
      </div>
      <form action="/logout" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn-logout" style="width:100%; cursor:pointer;">🚪 Keluar</button>
      </form>
    @else
      <a class="nav-item" href="/login"><span class="nav-ico">🔑</span> Login</a>
      <a class="nav-item" href="/register"><span class="nav-ico">📝</span> Daftar</a>
    @endauth
  </div>
</aside>

<main class="main">
  @if(session('success'))
    <div class="flash success">✓ {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="flash error">✕ {{ session('error') }}</div>
  @endif

  @yield('content')
</main>

<script>
  function applyTheme(mode) {
    if (mode === 'light') {
      document.body.classList.add('light-mode');
    } else {
      document.body.classList.remove('light-mode');
    }
  }
  function toggleTheme() {
    if (document.body.classList.contains('light-mode')) {
      document.body.classList.remove('light-mode');
      localStorage.setItem('theme', 'dark');
    } else {
      document.body.classList.add('light-mode');
      localStorage.setItem('theme', 'light');
    }
  }
  (function() {
    const saved = localStorage.getItem('theme');
    if (saved === 'light') applyTheme('light');
    else applyTheme('dark');
  })();

  // Auto close flash
  setTimeout(() => {
    const f = document.querySelector('.flash');
    if (f) { f.style.opacity='0'; f.style.transition='opacity 0.5s'; setTimeout(()=>f.remove(),500); }
  }, 3500);
</script>
@stack('scripts')
</body>
</html>