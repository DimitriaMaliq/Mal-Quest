@extends('layouts.app')

@push('styles')
<style>
.content-grid { display:grid; grid-template-columns:1fr 260px; gap:1.25rem; }
.left-col { display:flex; flex-direction:column; gap:1.25rem; }
.right-col { display:flex; flex-direction:column; gap:1rem; }

/* HERO */
.hero { grid-column:1/-1; background:linear-gradient(135deg,#1A2D6B 0%,#2D6BE4 60%,#6CB4EE 100%); border-radius:22px; padding:2rem 2.5rem; display:flex; align-items:center; justify-content:space-between; position:relative; overflow:hidden; box-shadow:0 16px 40px rgba(26,45,107,.25); animation:fadeUp .5s ease both; }
.hero::before { content:''; position:absolute; top:-40px; right:200px; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,.06); }
.hero-left h3 { font-family:'Fredoka',sans-serif; font-size:1.65rem; color:white; margin-bottom:.4rem; }
.hero-left p { color:rgba(255,255,255,.8); font-size:.83rem; max-width:300px; line-height:1.6; margin-bottom:1rem; }
.hero-btn { display:inline-flex; align-items:center; gap:.4rem; background:rgba(255,255,255,.2); border:2px solid rgba(255,255,255,.4); color:white; border-radius:12px; padding:.55rem 1.25rem; font-weight:700; font-size:.82rem; text-decoration:none; transition:all .25s; }
.hero-btn:hover { background:rgba(255,255,255,.3); color:white; }
.hero-illustration { display:flex; align-items:flex-end; gap:.5rem; position:relative; z-index:2; }
.book { border-radius:4px 8px 8px 4px; animation:bookFloat 3s ease-in-out infinite alternate; }
.book-1 { width:45px;height:75px;background:linear-gradient(180deg,#FFD93D,#FF9F43);box-shadow:-4px 4px 0 #C97B00; }
.book-2 { width:40px;height:90px;background:linear-gradient(180deg,#6CB4EE,#2D6BE4);box-shadow:-4px 4px 0 #1A4AAA;animation-delay:.5s; }
.book-3 { width:50px;height:65px;background:linear-gradient(180deg,#A78BFA,#6B5CE7);box-shadow:-4px 4px 0 #4A3BBF;animation-delay:1s; }
.book-4 { width:38px;height:80px;background:linear-gradient(180deg,#6BCB77,#3AA649);box-shadow:-4px 4px 0 #2A7A38;animation-delay:.3s; }
@keyframes bookFloat { from{transform:translateY(0)} to{transform:translateY(-8px)} }

/* MATERI CARDS */
.section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:.85rem; }
.view-all { font-size:.72rem; font-weight:700; color:var(--blue); text-decoration:none; }
.materi-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:.85rem; }
.card-materi { background:var(--white); border-radius:18px; overflow:hidden; text-decoration:none; color:inherit; border:2px solid var(--border); transition:all .3s cubic-bezier(.34,1.56,.64,1); display:block; animation:fadeUp .4s ease both; }
.card-materi:hover { transform:translateY(-7px); box-shadow:0 18px 36px rgba(45,107,228,.15); border-color:var(--blue-md); color:inherit; }
.card-img { height:90px; display:flex; align-items:center; justify-content:center; font-size:2.2rem; position:relative; }
.card-body { padding:.7rem .75rem .8rem; }
.card-name { font-weight:700; font-size:.78rem; color:var(--dark); margin-bottom:.2rem; }
.card-sub  { font-size:.68rem; color:var(--muted); }
.card-rating { display:flex; align-items:center; gap:.3rem; margin-top:.4rem; }
.card-rating i { color:#FFD93D; font-size:.7rem; }
.card-rating span { font-size:.68rem; font-weight:700; color:var(--dark); }
.fav-btn { position:absolute; top:8px; right:8px; width:26px; height:26px; border-radius:50%; background:white; display:flex; align-items:center; justify-content:center; font-size:.72rem; color:#ccc; box-shadow:0 2px 8px rgba(0,0,0,.1); }

/* ONGOING */
.ongoing-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:.85rem; }
.card-ongoing { background:var(--white); border-radius:18px; overflow:hidden; text-decoration:none; color:inherit; border:2px solid var(--border); transition:all .3s cubic-bezier(.34,1.56,.64,1); display:block; }
.card-ongoing:hover { transform:translateY(-6px); box-shadow:0 14px 30px rgba(45,107,228,.12); border-color:var(--blue-md); color:inherit; }
.ongoing-img { height:80px; display:flex; align-items:center; justify-content:center; font-size:2rem; }
.progress-mini { height:4px; background:var(--border); margin:0 .75rem .75rem; border-radius:99px; overflow:hidden; }
.progress-fill { height:100%; border-radius:99px; background:linear-gradient(90deg,var(--blue),var(--blue-lt)); }

/* RIGHT PANEL */
.card-right { background:var(--white); border-radius:18px; padding:1rem; border:2px solid var(--border); animation:fadeUp .5s ease both; }
.achieve-item { display:flex; align-items:center; gap:.65rem; margin-bottom:.65rem; }
.achieve-bar { height:6px; border-radius:99px; background:var(--border); overflow:hidden; margin-top:3px; }
.achieve-fill { height:100%; border-radius:99px; background:linear-gradient(90deg,var(--blue),var(--blue-lt)); }
.best-item { display:flex; align-items:center; gap:.65rem; padding:.5rem .4rem; border-radius:10px; cursor:pointer; transition:background .2s; border-bottom:1px solid var(--border); }
.best-item:last-child { border-bottom:none; }
.best-item:hover { background:var(--sky); }
.best-icon { width:34px; height:34px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0; }
.start-btn { background:linear-gradient(135deg,var(--blue),var(--blue-lt)); color:white; border:none; border-radius:8px; padding:.3rem .65rem; font-size:.68rem; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(45,107,228,.25); white-space:nowrap; }

/* Card bg colors */
.cm-1 .card-img, .cm-1 .ongoing-img { background:linear-gradient(135deg,#EBF4FF,#C7E2FF); }
.cm-2 .card-img, .cm-2 .ongoing-img { background:linear-gradient(135deg,#E8FAE9,#C5F0C9); }
.cm-3 .card-img, .cm-3 .ongoing-img { background:linear-gradient(135deg,#FFF3E0,#FFD9A8); }
.cm-4 .card-img, .cm-4 .ongoing-img { background:linear-gradient(135deg,#F3E8FF,#DFC5FF); }
.cm-5 .card-img, .cm-5 .ongoing-img { background:linear-gradient(135deg,#E0FAF9,#B8F0ED); }
.cm-6 .card-img, .cm-6 .ongoing-img { background:linear-gradient(135deg,#FFF0F6,#FFD6E8); }

.card-materi:nth-child(1){animation-delay:.05s}
.card-materi:nth-child(2){animation-delay:.10s}
.card-materi:nth-child(3){animation-delay:.15s}
.card-materi:nth-child(4){animation-delay:.20s}
</style>
@endpush

@section('content')

<div class="content-grid">

  {{-- HERO --}}
  <div class="hero">
    <div class="hero-left" style="position:relative;z-index:2;">
      <h3>Hai, {{ auth()->user()->name ?? 'Siswa' }}!<br>Siap belajar hari ini?</h3>
      <p>Platform belajar yang seru dan menyenangkan.<br>Tingkatkan nilaimu sekarang!</p>
      <a href="{{ route('materi.index') }}" class="hero-btn">
        <i class="bi bi-play-circle-fill"></i> Mulai Belajar
      </a>
    </div>
    <div class="hero-illustration">
      <div class="book book-1"></div>
      <div class="book book-2"></div>
      <div class="book book-3"></div>
      <div class="book book-4"></div>
    </div>
  </div>

  {{-- LEFT --}}
  <div class="left-col">

    {{-- Materi Populer --}}
    <div class="materi-grid">
    @php
        $colors = ['cm-1','cm-2','cm-3','cm-4','cm-5','cm-6'];
        $icons  = [
        'bi-calculator-fill',
        'bi-book-fill',
        'bi-eyedropper',
        'bi-bank2',
        'bi-globe-americas',
        'bi-translate'
        ];
    @endphp
    @foreach($materis->take(4) as $i => $m)
    <a href="{{ route('materi.show', $m) }}" class="card-materi">
        <div class="card-img" style="background:{{ $m->warna }}22;">
            <i class="bi {{ $m->ikon }}" style="font-size:2rem;color:{{ $m->warna }};"></i>
            <div class="fav-btn"><i class="bi bi-heart-fill"></i></div>
        </div>
        <div class="card-body">
            <div class="card-name">{{ $m->nama }}</div>
            <div class="card-sub">{{ $m->kuis->count() }} kuis tersedia</div>
            <div class="card-rating">
                <i class="bi bi-star-fill"></i>
                <span>4.8</span>
            </div>
        </div>
    </a>
    @endforeach
    </div>

   {{-- Sedang Dipelajari --}}
<div>
  <div class="section-head">
    <div class="section-title">
      <i class="bi bi-lightning-charge-fill" style="color:var(--blue)"></i> Sedang Dipelajari
    </div>
    <a href="{{ route('progress.index') }}" class="view-all">LIHAT SEMUA</a>
  </div>
  <div class="ongoing-grid">
   @foreach($materis->skip(4) as $i => $m)
<a href="{{ route('materi.show', $m) }}" class="card-ongoing">
    <div class="ongoing-img" style="background:{{ $m->warna }}22;">
        <i class="bi {{ $m->ikon }}" style="font-size:2rem;color:{{ $m->warna }};"></i>
    </div>
    <div class="card-body">
        <div class="card-name">{{ $m->nama }}</div>
        <div class="card-sub">{{ $m->kuis->count() }} kuis tersedia</div>
    </div>
    <div class="progress-mini">
        <div class="progress-fill" style="width:0%"></div>
    </div>
</a>
@endforeach
  </div>
</div>
  </div>

  {{-- RIGHT --}}
  <div class="right-col">

    {{-- Achievement --}}
    <div class="card-right">
      <div style="margin-bottom:.85rem;">
        <div class="section-title" style="font-size:.88rem;"><i class="bi bi-trophy-fill"></i> Pencapaian</div>
        <div style="font-size:.68rem;color:var(--muted);">Terus tingkatkan prestasimu!</div>
      </div>
      <div class="achieve-item">
        <div style="width:32px;height:32px;border-radius:50%;background:#EBF4FF;display:flex;align-items:center;justify-content:center;font-size:1rem;">🥇</div>
        <div style="flex:1;">
          <div style="font-size:.75rem;font-weight:700;color:var(--dark);">Top Scorer</div>
          <div class="achieve-bar"><div class="achieve-fill" style="width:85%"></div></div>
          <div style="font-size:.65rem;color:var(--muted);">85% tercapai · 7 hari lagi</div>
        </div>
      </div>
      <div class="achieve-item">
        <div style="width:32px;height:32px;border-radius:50%;background:#F0FFF4;display:flex;align-items:center;justify-content:center;font-size:1rem;"><i class="bi bi-calendar-check-fill"></i></div>
        <div style="flex:1;">
          <div style="font-size:.75rem;font-weight:700;color:var(--dark);">Streak 30 Hari</div>
          <div class="achieve-bar"><div class="achieve-fill" style="width:33%"></div></div>
          <div style="font-size:.65rem;color:var(--muted);">33% tercapai · 12 hari lagi</div>
        </div>
      </div>
    </div>

    {{-- Rekomendasi --}}
    <div class="card-right">
      <div class="section-head" style="margin-bottom:.65rem;">
        <div class="section-title" style="font-size:.88rem;"><i class="bi bi-star-fill"></i> Rekomendasi</div>
        <a href="{{ route('materi.index') }}" class="view-all">SEMUA</a>
      </div>
        @foreach($materis->take(5) as $i => $m)
    <div class="best-item">
        <div class="best-icon" style="background:{{ $m->warna }}22;">
            <i class="bi {{ $m->ikon }}" style="font-size:1.2rem;color:{{ $m->warna }};"></i>
        </div>
        <div style="flex:1;">
            <div style="font-size:.75rem;font-weight:700;color:var(--dark);">{{ $m->nama }}</div>
            <div style="display:flex;align-items:center;gap:.2rem;">
                <i class="bi bi-star-fill" style="color:#FFD93D;font-size:.65rem;"></i>
                <span style="font-size:.65rem;color:var(--muted);">4.{{ $i+5 }}</span>
            </div>
        </div>
        <a href="{{ route('materi.show', $m) }}" class="start-btn">Mulai</a>
    </div>
    @endforeach
    </div>

  </div>
</div>

@endsection
