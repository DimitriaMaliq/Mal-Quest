<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Admin – MAL'QUEST</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --navy:#1A2D6B;--blue:#2D6BE4;--blue-lt:#6CB4EE;
  --bg:#F0F6FF;--white:#fff;--dark:#1A2D45;
  --muted:#7B91B0;--border:#D9E8F8;--sidebar-w:220px;
  --red:#E53E3E;--green:#38A169;--yellow:#D69E2E;
}
body{font-family:'Inter',sans-serif;background:var(--bg);display:flex;min-height:100vh;}

/* SIDEBAR */
.sidebar{width:var(--sidebar-w);background:var(--navy);min-height:100vh;position:fixed;left:0;top:0;bottom:0;display:flex;flex-direction:column;padding:1.5rem 1rem;z-index:50;}
.sidebar-brand{font-family:'DM Sans',sans-serif;font-weight:800;font-size:1.2rem;color:white;display:flex;align-items:center;gap:.6rem;margin-bottom:.5rem;text-decoration:none;}
.brand-icon{width:36px;height:36px;background:var(--blue);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;}
.admin-badge{font-size:.6rem;font-weight:700;background:rgba(255,255,255,.15);color:rgba(255,255,255,.7);border-radius:99px;padding:.15rem .6rem;margin-bottom:1.5rem;display:inline-block;}
.sidebar-label{font-size:.6rem;font-weight:700;color:rgba(255,255,255,.4);letter-spacing:.1em;text-transform:uppercase;margin-bottom:.4rem;padding:0 .5rem;}
.nav-item{display:flex;align-items:center;gap:.65rem;padding:.6rem .75rem;border-radius:10px;color:rgba(255,255,255,.6);font-weight:600;font-size:.82rem;text-decoration:none;transition:all .2s;margin-bottom:.1rem;cursor:pointer;width:100%;border:none;background:none;text-align:left;}
.nav-item:hover{background:rgba(255,255,255,.1);color:white;}
.nav-item.active{background:var(--blue);color:white;box-shadow:0 4px 14px rgba(45,107,228,.4);}
.nav-item i{font-size:1rem;width:18px;text-align:center;}
.sidebar-divider{height:1px;background:rgba(255,255,255,.1);margin:1rem 0;}
.back-site{display:flex;align-items:center;gap:.5rem;color:rgba(255,255,255,.5);font-size:.75rem;font-weight:600;text-decoration:none;padding:.5rem .75rem;border-radius:10px;transition:all .2s;margin-top:auto;}
.back-site:hover{color:white;background:rgba(255,255,255,.1);}

/* MAIN */
.main-wrap{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;}
.topbar{background:var(--white);border-bottom:2px solid var(--border);padding:.85rem 1.75rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;}
.topbar-title{font-family:'DM Sans',sans-serif;font-weight:700;font-size:1rem;color:var(--dark);}
.topbar-right{display:flex;align-items:center;gap:.75rem;}
.admin-pill{background:var(--blue);color:white;border-radius:99px;padding:.3rem .85rem;font-size:.72rem;font-weight:700;}
.avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-lt));display:flex;align-items:center;justify-content:center;color:white;font-size:.8rem;font-weight:700;}

/* CONTENT */
.content{padding:1.5rem 1.75rem;}

/* CARDS */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;}
.page-title{font-family:'DM Sans',sans-serif;font-weight:700;font-size:1.3rem;color:var(--dark);}
.btn-add{display:inline-flex;align-items:center;gap:.4rem;background:linear-gradient(135deg,var(--navy),var(--blue));color:white;border:none;border-radius:10px;padding:.55rem 1.1rem;font-weight:700;font-size:.82rem;cursor:pointer;text-decoration:none;transition:all .2s;box-shadow:0 4px 14px rgba(45,107,228,.3);}
.btn-add:hover{opacity:.88;color:white;}

/* TABLE */
.table-card{background:var(--white);border-radius:18px;border:2px solid var(--border);overflow:hidden;}
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead{background:var(--bg);}
th{padding:.85rem 1.1rem;text-align:left;font-size:.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;border-bottom:2px solid var(--border);}
td{padding:.85rem 1.1rem;font-size:.82rem;color:var(--dark);border-bottom:1px solid var(--border);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#FAFCFF;}

/* BADGES */
.badge{display:inline-block;border-radius:99px;padding:.2rem .7rem;font-size:.68rem;font-weight:700;}
.badge-blue{background:#EBF4FF;color:var(--blue);}
.badge-green{background:#F0FFF4;color:var(--green);}
.badge-red{background:#FFF5F5;color:var(--red);}
.badge-yellow{background:#FFFFF0;color:var(--yellow);}

/* ACTION BUTTONS */
.btn-edit{display:inline-flex;align-items:center;gap:.3rem;background:#EBF4FF;color:var(--blue);border:none;border-radius:8px;padding:.35rem .75rem;font-size:.72rem;font-weight:700;cursor:pointer;text-decoration:none;transition:all .2s;}
.btn-edit:hover{background:var(--blue);color:white;}
.btn-del{display:inline-flex;align-items:center;gap:.3rem;background:#FFF5F5;color:var(--red);border:none;border-radius:8px;padding:.35rem .75rem;font-size:.72rem;font-weight:700;cursor:pointer;transition:all .2s;}
.btn-del:hover{background:var(--red);color:white;}

/* FORM */
.form-card{background:var(--white);border-radius:18px;border:2px solid var(--border);padding:1.75rem;max-width:640px;}
.form-group{margin-bottom:1.1rem;}
.form-label{display:block;font-size:.78rem;font-weight:700;color:var(--dark);margin-bottom:.4rem;}
.form-control{width:100%;padding:.65rem 1rem;border:2px solid var(--border);border-radius:10px;font-family:'Inter',sans-serif;font-size:.85rem;color:var(--dark);outline:none;transition:border-color .2s;background:#FAFCFF;}
.form-control:focus{border-color:var(--blue);background:white;}
select.form-control{cursor:pointer;}
textarea.form-control{resize:vertical;min-height:90px;}
.form-hint{font-size:.7rem;color:var(--muted);margin-top:.3rem;}
.btn-save{display:inline-flex;align-items:center;gap:.4rem;background:linear-gradient(135deg,var(--navy),var(--blue));color:white;border:none;border-radius:10px;padding:.65rem 1.5rem;font-weight:700;font-size:.85rem;cursor:pointer;box-shadow:0 4px 14px rgba(45,107,228,.3);transition:all .2s;}
.btn-save:hover{opacity:.88;}
.btn-cancel{display:inline-flex;align-items:center;gap:.4rem;background:var(--bg);color:var(--muted);border:2px solid var(--border);border-radius:10px;padding:.65rem 1.25rem;font-weight:700;font-size:.85rem;cursor:pointer;text-decoration:none;transition:all .2s;margin-right:.5rem;}
.btn-cancel:hover{border-color:var(--blue);color:var(--blue);}

/* ALERT */
.alert-success{background:#F0FFF4;border:2px solid #C6F6D5;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;font-size:.82rem;color:var(--green);font-weight:600;display:flex;align-items:center;gap:.5rem;}

/* STAT CARDS */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;}
.stat-box{background:var(--white);border-radius:16px;padding:1.1rem 1.25rem;border:2px solid var(--border);display:flex;align-items:center;gap:.85rem;}
.stat-box-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;}
.stat-box-val{font-family:'DM Sans',sans-serif;font-size:1.4rem;font-weight:800;color:var(--dark);line-height:1;}
.stat-box-lbl{font-size:.7rem;color:var(--muted);font-weight:600;margin-top:2px;}
</style>
@stack('styles')
</head>
<body>

<aside class="sidebar">
  <a href="{{ route('admin.materi.index') }}" class="sidebar-brand">
    <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
    MAL'QUEST
  </a>
  <div class="admin-badge">ADMIN PANEL</div>

  <div class="sidebar-label">Kelola Data</div>
  <a href="{{ route('admin.materi.index') }}" class="nav-item {{ request()->routeIs('admin.materi*') ? 'active' : '' }}">
    <i class="bi bi-journal-richtext"></i> Materi
  </a>
  <a href="{{ route('admin.kuis.index') }}" class="nav-item {{ request()->routeIs('admin.kuis*') ? 'active' : '' }}">
    <i class="bi bi-controller"></i> Kuis
  </a>
  <a href="{{ route('admin.soal.index') }}" class="nav-item {{ request()->routeIs('admin.soal*') ? 'active' : '' }}">
    <i class="bi bi-patch-question-fill"></i> Soal
  </a>
  <a href="{{ route('admin.user.index') }}" class="nav-item {{ request()->routeIs('admin.user*') ? 'active' : '' }}">
    <i class="bi bi-people-fill"></i> User/Siswa
  </a>

  <div class="sidebar-divider"></div>

  <a href="{{ route('dashboard') }}" class="back-site">
    <i class="bi bi-arrow-left-circle"></i> Kembali ke Siswa
  </a>

 <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin logout?')">
    @csrf
    <button type="submit" class="nav-item" style="color:#E53E3E;">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form> 
</aside>

<div class="main-wrap">
  <div class="topbar">
    <div class="topbar-title">@yield('page-title', 'Dashboard Admin')</div>
    <div class="topbar-right">
      <div class="admin-pill"><i class="bi bi-shield-fill me-1"></i>Admin</div>
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
    </div>
  </div>

  <div class="content">
    @if(session('success'))
    <div class="alert-success">
      <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
    @endif

    @yield('content')
  </div>
</div>

@stack('scripts')
</body>
</html>
