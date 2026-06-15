@extends('layouts.app')

@push('styles')
<style>
.hasil-wrap { max-width:500px; margin:2rem auto; text-align:center; }
.hasil-card { background:white; border-radius:24px; padding:2.5rem; border:2px solid #D9E8F8; box-shadow:0 16px 40px rgba(45,107,228,.1); }
.nilai-circle { width:140px; height:140px; border-radius:50%; margin:0 auto 1.5rem; display:flex; flex-direction:column; align-items:center; justify-content:center; position:relative; }
.nilai-angka { font-family:'DM Sans',sans-serif; font-size:2.5rem; font-weight:800; line-height:1; }
.nilai-lbl { font-size:.72rem; font-weight:600; opacity:.8; }
.lulus-badge { display:inline-flex; align-items:center; gap:.4rem; border-radius:99px; padding:.4rem 1.1rem; font-weight:700; font-size:.85rem; margin-bottom:1.25rem; }
.hasil-title { font-family:'DM Sans',sans-serif; font-size:1.4rem; font-weight:700; color:#1A2D45; margin-bottom:.4rem; }
.hasil-sub { color:#7B91B0; font-size:.82rem; margin-bottom:1.5rem; }
.stats-row { display:flex; gap:.75rem; margin-bottom:1.5rem; }
.stat-item { flex:1; background:#F0F6FF; border-radius:12px; padding:.85rem; }
.stat-v { font-family:'DM Sans',sans-serif; font-size:1.3rem; font-weight:700; color:#1A2D45; }
.stat-l { font-size:.68rem; color:#7B91B0; font-weight:600; margin-top:2px; }
.btn-row { display:flex; gap:.75rem; }
.btn-ulang { flex:1; padding:.65rem; border-radius:12px; border:2px solid #D9E8F8; background:white; color:#2D6BE4; font-weight:700; font-size:.85rem; cursor:pointer; text-decoration:none; display:flex; align-items:center; justify-content:center; transition:all .2s; }
.btn-ulang:hover { background:#EBF4FF; color:#2D6BE4; }
.btn-lanjut { flex:1; padding:.65rem; border-radius:12px; background:linear-gradient(135deg,#2D6BE4,#6CB4EE); color:white; font-weight:700; font-size:.85rem; text-decoration:none; display:flex; align-items:center; justify-content:center; box-shadow:0 6px 18px rgba(45,107,228,.3); transition:opacity .2s; }
.btn-lanjut:hover { opacity:.85; color:white; }
</style>
@endpush

@section('content')
<div class="hasil-wrap">
    <div class="hasil-card">

        {{-- Lingkaran nilai --}}
        @php $lulus = $hasil['lulus']; $nilai = $hasil['nilai']; @endphp
        <div class="nilai-circle"
             style="background:{{ $lulus ? 'linear-gradient(135deg,#6BCB77,#38A169)' : 'linear-gradient(135deg,#FF6B6B,#E53E3E)' }}">
            <div class="nilai-angka" style="color:white;">{{ $nilai }}</div>
            <div class="nilai-lbl" style="color:rgba(255,255,255,.85);">/ 100</div>
        </div>

        {{-- Badge lulus/tidak --}}
        <div class="lulus-badge"
             style="{{ $lulus ? 'background:#F0FFF4;color:#38A169;' : 'background:#FFF5F5;color:#E53E3E;' }}">
            {!! $lulus ? '<i class="bi bi-patch-check-fill"></i> Selamat, Kamu Lulus!' : '<i class="bi bi-x-circle-fill"></i> Belum Lulus, Semangat!' !!}
        </div>

        <div class="hasil-title">{{ $kuis->judul }}</div>
        <div class="hasil-sub">{{ $kuis->materi->nama }}</div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-v">{{ $hasil['jawaban_benar'] }}</div>
                <div class="stat-l">Jawaban Benar</div>
            </div>
            <div class="stat-item">
                <div class="stat-v">{{ $hasil['total_soal'] - $hasil['jawaban_benar'] }}</div>
                <div class="stat-l">Jawaban Salah</div>
            </div>
            <div class="stat-item">
                <div class="stat-v">{{ $kuis->nilai_lulus }}</div>
                <div class="stat-l">Nilai Lulus</div>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="btn-row">
            <a href="{{ route('kuis.show', $kuis) }}" class="btn-ulang"><i class="bi bi-arrow-repeat"></i> Ulangi</a>
            <a href="{{ route('materi.index') }}" class="btn-lanjut"><i class="bi bi-journals"></i> Materi Lain</a>
        </div>

    </div>
</div>
@endsection
