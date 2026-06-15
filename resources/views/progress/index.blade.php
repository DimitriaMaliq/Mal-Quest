@extends('layouts.app')

@push('styles')
<style>
.stat-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem; }
.stat-box { background:white; border-radius:18px; padding:1.25rem; border:2px solid #D9E8F8; text-align:center; }
.stat-box .val { font-family:'DM Sans',sans-serif; font-size:2rem; font-weight:800; color:#1A2D45; }
.stat-box .lbl { font-size:.75rem; color:#7B91B0; font-weight:600; margin-top:.2rem; }

.riwayat-card { background:white; border-radius:18px; border:2px solid #D9E8F8; overflow:hidden; }
.riwayat-header { padding:1rem 1.25rem; border-bottom:2px solid #D9E8F8; font-family:'DM Sans',sans-serif; font-weight:700; color:#1A2D45; }
.riwayat-item { display:flex; align-items:center; gap:1rem; padding:1rem 1.25rem; border-bottom:1px solid #F0F6FF; transition:background .2s; }
.riwayat-item:last-child { border-bottom:none; }
.riwayat-item:hover { background:#F8FBFF; }
.ri-icon { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.ri-info { flex:1; }
.ri-nama { font-weight:700; font-size:.85rem; color:#1A2D45; }
.ri-sub  { font-size:.72rem; color:#7B91B0; margin-top:2px; }
.ri-nilai { text-align:right; }
.nilai-badge { font-family:'DM Sans',sans-serif; font-size:1.1rem; font-weight:800; }
.lulus-pill { font-size:.65rem; font-weight:700; border-radius:99px; padding:.15rem .55rem; display:inline-block; margin-top:2px; }

.empty-state { text-align:center; padding:3rem; color:#7B91B0; }
.page-title { font-family:'DM Sans',sans-serif; font-size:1.5rem; font-weight:700; color:#1A2D45; margin-bottom:.3rem; }
.page-sub { color:#7B91B0; font-size:.85rem; margin-bottom:1.5rem; }
</style>
@endpush

@section('content')

<div class="page-title"><i class="bi bi-bar-chart-fill"></i> Progress Belajar</div>
<div class="page-sub">Pantau perkembangan belajarmu di sini!</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-box">
        <div class="val">{{ $totalKuis }}</div>
        <div class="lbl"><i class="bi bi-bullseye"></i> Total Kuis Dikerjakan</div>
    </div>
    <div class="stat-box">
        <div class="val" style="color:#38A169;">{{ $totalLulus }}</div>
        <div class="lbl"><i class="bi bi-patch-check-fill"></i> Kuis Lulus</div>
    </div>
    <div class="stat-box">
        <div class="val" style="color:#2D6BE4;">{{ number_format($rataRata, 1) }}</div>
        <div class="lbl"><i class="bi bi-star-fill"></i> Rata-rata Nilai</div>
    </div>
</div>

{{-- Riwayat --}}
<div class="riwayat-card">
    <div class="riwayat-header"><i class="bi bi-clipboard2-data-fill"></i> Riwayat Pengerjaan Kuis</div>

    @forelse($riwayat as $r)
    <div class="riwayat-item">
        <div class="ri-icon"
             style="{{ $r->lulus ? 'background:#F0FFF4;color:#38A169;' : 'background:#FFF5F5;color:#E53E3E;' }}">
             {!! $r->lulus ? '<i class="bi bi-trophy-fill"></i>' : '<i class="bi bi-pencil-square"></i>' !!}
        </div>
        <div class="ri-info">
            <div class="ri-nama">{{ $r->kuis->judul ?? '-' }}</div>
            <div class="ri-sub">
                {{ $r->materi->nama ?? '-' }} &nbsp;·&nbsp;
                {{ $r->created_at->format('d M Y, H:i') }}
            </div>
        </div>
        <div class="ri-nilai">
            <div class="nilai-badge"
                 style="{{ $r->nilai >= 70 ? 'color:#38A169;' : 'color:#E53E3E;' }}">
                {{ $r->nilai }}
            </div>
            <div class="lulus-pill"
                 style="{{ $r->lulus ? 'background:#F0FFF4;color:#38A169;' : 'background:#FFF5F5;color:#E53E3E;' }}">
                {{ $r->lulus ? 'Lulus' : 'Belum Lulus' }}
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <div style="font-size:3rem;margin-bottom:.75rem;"><i class="bi bi-inbox-fill"></i></div>
        <div style="font-weight:700;margin-bottom:.3rem;">Belum ada riwayat</div>
        <div style="font-size:.8rem;">Yuk kerjain kuis pertamamu!</div>
        <a href="{{ route('materi.index') }}"
           style="display:inline-block;margin-top:1rem;background:linear-gradient(135deg,#2D6BE4,#6CB4EE);color:white;border-radius:12px;padding:.6rem 1.5rem;font-weight:700;font-size:.85rem;text-decoration:none;">
            Mulai Belajar <i class="bi bi-rocket-takeoff-fill"></i>
        </a>
    </div>

    @endforelse
</div>

@endsection
