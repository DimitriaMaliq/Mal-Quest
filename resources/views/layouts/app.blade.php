<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>MAL'QUEST</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --navy:    #1A2D6B;
  --blue:    #2D6BE4;
  --blue-md: #4A90D9;
  --blue-lt: #6CB4EE;
  --sky:     #EBF4FF;
  --bg:      #F0F6FF;
  --white:   #FFFFFF;
  --dark:    #1A2D45;
  --muted:   #7B91B0;
  --border:  #D9E8F8;
  --sidebar-w: 200px;
}
body { font-family:'Inter',sans-serif; background:var(--bg); min-height:100vh; display:flex; }

/* SIDEBAR */
.sidebar { width:var(--sidebar-w); min-height:100vh; background:var(--white); border-right:2px solid var(--border); display:flex; flex-direction:column; padding:1.5rem 1rem; position:fixed; left:0; top:0; bottom:0; z-index:50; }
.sidebar-brand { font-family:'DM Sans',sans-serif; font-weight:800; font-size:1.3rem; color:var(--navy); display:flex; align-items:center; gap:.5rem; margin-bottom:2rem; text-decoration:none; }
.brand-icon { width:34px; height:34px; background:linear-gradient(135deg,var(--blue),var(--blue-lt)); border-radius:10px; display:flex; align-items:center; justify-content:center; color:white; font-size:.9rem; box-shadow:0 4px 12px rgba(45,107,228,.35); }
.sidebar-label { font-size:.65rem; font-weight:700; color:var(--muted); letter-spacing:.08em; text-transform:uppercase; margin-bottom:.5rem; padding:0 .5rem; }
.nav-item { display:flex; align-items:center; gap:.65rem; padding:.6rem .75rem; border-radius:12px; color:var(--muted); font-weight:600; font-size:.82rem; text-decoration:none; transition:all .2s; margin-bottom:.15rem; cursor:pointer; width:100%; border:none; background:none; text-align:left; }
.nav-item:hover { background:var(--sky); color:var(--blue); }
.nav-item.active { background:linear-gradient(135deg,var(--blue),var(--blue-md)); color:white; box-shadow:0 4px 14px rgba(45,107,228,.3); }
.nav-item i { font-size:1rem; width:18px; text-align:center; }
.sidebar-divider { height:1px; background:var(--border); margin:1rem 0; }
.upgrade-card { background:linear-gradient(135deg,var(--navy),var(--blue)); border-radius:16px; padding:1rem .85rem; text-align:center; color:white; margin-bottom:1rem; }
.upgrade-card p { font-size:.72rem; opacity:.85; margin-bottom:.65rem; line-height:1.4; }

/* MAIN */
.main-wrap { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; }

/* TOPBAR */
.topbar { background:var(--white); border-bottom:2px solid var(--border); padding:.85rem 1.75rem; display:flex; align-items:center; gap:1rem; position:sticky; top:0; z-index:40; }
.search-box { display:flex; align-items:center; gap:.5rem; background:var(--bg); border:2px solid var(--border); border-radius:12px; padding:.45rem .85rem; flex:1; max-width:280px; }
.search-box input { border:none; background:none; outline:none; font-family:'Inter',sans-serif; font-size:.82rem; color:var(--dark); width:100%; }
.search-box i { color:var(--muted); font-size:.9rem; }
.topbar-right { margin-left:auto; display:flex; align-items:center; gap:.75rem; }
.topbar-btn { width:36px; height:36px; border-radius:10px; background:var(--bg); border:2px solid var(--border); display:flex; align-items:center; justify-content:center; color:var(--muted); cursor:pointer; transition:all .2s; font-size:.9rem; }
.topbar-btn:hover { background:var(--sky); color:var(--blue); border-color:var(--blue-lt); }
.live-badge { display:flex; align-items:center; gap:.35rem; background:#FF4757; color:white; border-radius:99px; padding:.3rem .75rem; font-size:.72rem; font-weight:700; }
.live-dot { width:6px; height:6px; border-radius:50%; background:white; animation:blink 1s infinite; }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }
.avatar { width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--blue),var(--blue-lt)); display:flex; align-items:center; justify-content:center; color:white; font-size:.85rem; font-weight:700; box-shadow:0 3px 10px rgba(45,107,228,.3); cursor:pointer; }

@keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
</style>
@stack('styles')
</head>
<body>

<aside class="sidebar">
  <a href="{{ route('dashboard') }}" class="sidebar-brand">
    <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
    MAL'QUEST
  </a>

  <div class="sidebar-label">Menu</div>
  <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-house-heart-fill"></i> Home
  </a>
  <a href="{{ route('materi.index') }}" class="nav-item {{ request()->routeIs('materi*') || request()->routeIs('kuis*') ? 'active' : '' }}">
    <i class="bi bi-journal-richtext"></i> Materi
  </a>
  <a href="{{ route('materi.index') }}" class="nav-item">
    <i class="bi bi-controller"></i> Kuis
  </a>
  <a href="{{ route('progress.index') }}" class="nav-item {{ request()->routeIs('progress*') ? 'active' : '' }}">
    <i class="bi bi-graph-up-arrow"></i> Progress
  </a>

  <div class="sidebar-divider"></div>



  {{-- Logout --}}
 <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin logout?')">
    @csrf
    <button type="submit" class="nav-item" style="color:#E53E3E;">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form>
</aside>

<div class="main-wrap">
  <div class="topbar">
    <div class="search-box">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Cari materi...">
    </div>
    <div class="topbar-right">
      <div class="live-badge"><div class="live-dot"></div> Live</div>
      <div class="topbar-btn"><i class="bi bi-bell-fill"></i></div>
      <div class="avatar">
        {{ strtoupper(substr(auth()->user()->name ?? 'G', 0, 1)) }}
      </div>
    </div>
  </div>

  <div style="padding:1.5rem 1.75rem;">
    @yield('content')
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
