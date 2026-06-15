<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – MAL'QUEST</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
body {
    font-family:'Inter',sans-serif;
    background: linear-gradient(135deg, #1A2D6B 0%, #2D6BE4 60%, #6CB4EE 100%);
    min-height:100vh;
    display:flex; align-items:center; justify-content:center;
    position:relative; overflow:hidden;
}

/* Blob background */
.blob { position:absolute; border-radius:50%; filter:blur(80px); opacity:.15; }
.blob-1 { width:400px;height:400px;background:#6CB4EE;top:-100px;left:-100px; }
.blob-2 { width:300px;height:300px;background:#fff;bottom:-80px;right:-80px; }
.blob-3 { width:200px;height:200px;background:#FFD93D;top:50%;left:60%; }

.card {
    background:white;
    border-radius:24px;
    padding:2.5rem;
    width:100%; max-width:420px;
    box-shadow:0 24px 60px rgba(0,0,0,.2);
    position:relative; z-index:2;
    animation:popUp .4s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes popUp {
    from { opacity:0; transform:scale(.9) translateY(20px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}

.logo { display:flex; align-items:center; gap:.65rem; margin-bottom:1.75rem; }
.logo-icon {
    width:42px; height:42px;
    background:linear-gradient(135deg,#1A2D6B,#2D6BE4);
    border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    color:white; font-size:1.1rem;
    box-shadow:0 4px 14px rgba(45,107,228,.4);
}
.logo-text { font-family:'DM Sans',sans-serif; font-weight:800; font-size:1.3rem; color:#1A2D45; }

.card-title { font-family:'DM Sans',sans-serif; font-weight:700; font-size:1.4rem; color:#1A2D45; margin-bottom:.3rem; }
.card-sub { font-size:.82rem; color:#7B91B0; margin-bottom:1.75rem; }

.form-group { margin-bottom:1rem; }
.form-label { font-size:.78rem; font-weight:700; color:#1A2D45; margin-bottom:.4rem; display:block; }
.form-control {
    width:100%; padding:.7rem 1rem;
    border:2px solid #D9E8F8; border-radius:12px;
    font-family:'Inter',sans-serif; font-size:.85rem; color:#1A2D45;
    outline:none; transition:border-color .2s;
    background:#F8FBFF;
}
.form-control:focus { border-color:#2D6BE4; background:white; }

.input-icon-wrap { position:relative; }
.input-icon-wrap i {
    position:absolute; right:12px; top:50%;
    transform:translateY(-50%);
    color:#7B91B0; font-size:.9rem;
}

.remember-row { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem; }
.remember-row label { display:flex; align-items:center; gap:.4rem; font-size:.78rem; color:#7B91B0; cursor:pointer; font-weight:600; }
.remember-row input { accent-color:#2D6BE4; }
.forgot { font-size:.78rem; color:#2D6BE4; font-weight:600; text-decoration:none; }
.forgot:hover { text-decoration:underline; }

.btn-login {
    width:100%; padding:.75rem;
    background:linear-gradient(135deg,#1A2D6B,#2D6BE4);
    color:white; border:none; border-radius:12px;
    font-family:'DM Sans',sans-serif; font-weight:700; font-size:.92rem;
    cursor:pointer; transition:all .25s;
    box-shadow:0 6px 20px rgba(45,107,228,.4);
    margin-bottom:1.25rem;
}
.btn-login:hover { opacity:.88; transform:scale(.98); }

.divider { display:flex; align-items:center; gap:.75rem; margin-bottom:1.25rem; }
.divider hr { flex:1; border:none; border-top:2px solid #D9E8F8; }
.divider span { font-size:.72rem; color:#7B91B0; font-weight:600; }

.register-link { text-align:center; font-size:.8rem; color:#7B91B0; }
.register-link a { color:#2D6BE4; font-weight:700; text-decoration:none; }
.register-link a:hover { text-decoration:underline; }

.error-msg { background:#FFF5F5; border:2px solid #FFD9D9; border-radius:10px; padding:.65rem 1rem; margin-bottom:1rem; font-size:.78rem; color:#E53E3E; font-weight:600; }
</style>
</head>
<body>
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<div class="card">
    <div class="logo">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="logo-text">MAL'QUEST</div>
    </div>

    <div class="card-title">Selamat Datang! 👋</div>
    <div class="card-sub">Login untuk mulai belajar hari ini~</div>

    {{-- Error --}}
    @if ($errors->any())
    <div class="error-msg">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Email</label>
            <div class="input-icon-wrap">
                <input type="email" name="email" class="form-control"
                       placeholder="email@kamu.com"
                       value="{{ old('email') }}" required autofocus>
                <i class="bi bi-envelope-fill"></i>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-icon-wrap">
                <input type="password" name="password" class="form-control"
                       placeholder="••••••••" required>
                <i class="bi bi-lock-fill"></i>
            </div>
        </div>

        <div class="remember-row">
            <label>
                <input type="checkbox" name="remember">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
        </button>

        <div class="divider">
            <hr><span>atau</span><hr>
        </div>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini!</a>
        </div>
    </form>
</div>
</body>
</html>
