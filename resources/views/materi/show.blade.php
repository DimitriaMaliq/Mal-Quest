@extends('layouts.app')

@push('styles')
<style>
.back-btn { display:inline-flex; align-items:center; gap:.4rem; color:#7B91B0; font-weight:600; font-size:.82rem; text-decoration:none; margin-bottom:1.25rem; transition:color .2s; }
.back-btn:hover { color:#2D6BE4; }
.materi-header { background:linear-gradient(135deg,#1A2D6B,#2D6BE4,#6CB4EE); border-radius:20px; padding:2rem; color:white; margin-bottom:1.5rem; }
.materi-header h2 { font-family:'DM Sans',sans-serif; font-size:1.8rem; margin-bottom:.4rem; }
.materi-header p { opacity:.85; font-size:.85rem; }
.kuis-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
.card-kuis { background:white; border-radius:16px; padding:1.25rem; border:2px solid #D9E8F8; transition:all .3s; }
.card-kuis:hover { transform:translateY(-5px); box-shadow:0 12px 28px rgba(45,107,228,.15); border-color:#4A90D9; }
.kuis-title { font-weight:700; color:#1A2D45; margin-bottom:.4rem; font-size:.9rem; }
.kuis-info { font-size:.75rem; color:#7B91B0; margin-bottom:1rem; }
.btn-kuis { display:block; text-align:center; background:linear-gradient(135deg,#2D6BE4,#6CB4EE); color:white; border-radius:10px; padding:.55rem; font-weight:700; font-size:.82rem; text-decoration:none; transition:opacity .2s; }
.btn-kuis:hover { opacity:.85; color:white; }
.empty-state { text-align:center; padding:3rem; color:#7B91B0; }
</style>
@endpush

@section('content')

<a href="{{ route('materi.index') }}" class="back-btn">
  ← Kembali ke Materi
</a>

<div class="materi-header">
  <h2>{{ $materi->nama }}</h2>
  <p>{{ $materi->deskripsi ?? 'Pelajari materi ini dan uji kemampuanmu dengan kuis yang tersedia!' }}</p>
</div>

<div style="font-family:'DM Sans',sans-serif;font-size:1.05rem;color:#1A2D45;margin-bottom:1rem;">
  <i class="bi bi-bullseye"></i> Kuis Tersedia ({{ $kuis->count() }})
</div>

@if($kuis->count() > 0)
<div class="kuis-grid">
  @foreach($kuis as $k)
  <div class="card-kuis">
    <div class="kuis-title">{{ $k->judul }}</div>
    <div class="kuis-info">
      ⏱ {{ $k->durasi_menit }} menit &nbsp;·&nbsp;
      <i class="bi bi-patch-check-fill"></i> Lulus jika ≥ {{ $k->nilai_lulus }}
    </div>
    <a href="{{ route('kuis.show', $k) }}" class="btn-kuis">
    Mulai Kuis →
    </a>
  </div>
  @endforeach
</div>
@else
<div class="empty-state">
  <div style="font-size:3rem;margin-bottom:.75rem;"><i class="bi bi-inbox-fill"></i>    </div>
  <div style="font-weight:700;margin-bottom:.3rem;">Belum ada kuis</div>
  <div style="font-size:.8rem;">Kuis untuk materi ini belum tersedia, coba lagi nanti!</div>
</div>
@endif

@endsection
