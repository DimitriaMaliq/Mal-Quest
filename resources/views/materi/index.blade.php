@extends('layouts.app')

@push('styles')
<style>
.materi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.25rem; }
.card-m { background:white; border-radius:20px; padding:1.5rem; border:2px solid #D9E8F8; text-decoration:none; color:inherit; display:block; transition:all .3s cubic-bezier(.34,1.56,.64,1); }
.card-m:hover { transform:translateY(-8px); box-shadow:0 20px 40px rgba(45,107,228,.15); border-color:#4A90D9; color:inherit; }
.m-icon { width:60px; height:60px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin-bottom:1rem; }
.m-name { font-family:'DM Sans',sans-serif; font-size:1.1rem; font-weight:600; color:#1A2D45; margin-bottom:.4rem; }
.m-desc { font-size:.78rem; color:#7B91B0; margin-bottom:1rem; line-height:1.5; }
.m-badge { display:inline-flex; align-items:center; gap:.3rem; background:#EBF4FF; color:#2D6BE4; border-radius:99px; padding:.25rem .75rem; font-size:.72rem; font-weight:700; }
.page-title { font-family:'DM Sans',sans-serif; font-size:1.5rem; color:#1A2D45; margin-bottom:.3rem; }
.page-sub { color:#7B91B0; font-size:.85rem; margin-bottom:1.5rem; }
</style>
@endpush

@section('content')

<div class="page-title">Semua Materi</div>
<div class="page-sub">Pilih materi yang ingin kamu pelajari hari ini!</div>

<div class="materi-grid">
@php
  $bgcolors = ['#EBF4FF','#E8FAE9','#FFF3E0','#F3E8FF','#E0FAF9','#FFF0F6'];
  $icolors  = ['#2D6BE4','#38A169','#D69E2E','#805AD5','#2C9E98','#D53F8C'];
  $icons    = [
    'bi-calculator-fill',
    'bi-book-fill',
    'bi-eyedropper',
    'bi-bank2',
    'bi-globe-americas',
    'bi-translate'
  ];
@endphp
@foreach($materis as $i => $m)
@php
  $bgcolors = ['#EBF4FF','#E8FAE9','#FFF3E0','#F3E8FF','#E0FAF9','#FFF0F6'];
  $icolors  = ['#2D6BE4','#38A169','#D69E2E','#805AD5','#2C9E98','#D53F8C'];
@endphp
<a href="{{ route('materi.show', $m) }}" class="card-m">
  <div class="m-icon"
       style="background:{{ $m->warna }}22; color:{{ $m->warna }};">
    <i class="bi {{ $m->ikon ?? $icons[$i % 6] }}"></i>
  </div>
  <div class="m-name">{{ $m->nama }}</div>
  <div class="m-desc">{{ $m->deskripsi ?? 'Pelajari materi ini dan uji kemampuanmu!' }}</div>
  <div class="m-badge">
    <i class="bi bi-bullseye"></i> {{ $m->kuis->count() }} Kuis Tersedia
  </div>
</a>
@endforeach

</div>

@endsection
