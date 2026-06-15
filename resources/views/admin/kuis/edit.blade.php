@extends('admin.layout')
@section('page-title', 'Edit Kuis')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-pencil-fill me-2" style="color:#2D6BE4;"></i>Edit Kuis</div>
</div>

<div class="form-card">
  <form action="{{ route('admin.kuis.update', $kuis) }}" method="POST">
    @csrf @method('PUT')

    <div class="form-group">
      <label class="form-label">Materi</label>
      <select name="materi_id" class="form-control" required>
        <option value="">-- Pilih Materi --</option>
        @foreach($materis as $m)
        <option value="{{ $m->id }}" {{ old('materi_id', $kuis->materi_id) == $m->id ? 'selected' : '' }}>
          {{ $m->nama }}
        </option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label class="form-label">Judul Kuis</label>
      <input type="text" name="judul" class="form-control"
             value="{{ old('judul', $kuis->judul) }}" required>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
      <div class="form-group">
        <label class="form-label">Durasi (menit)</label>
        <input type="number" name="durasi_menit" class="form-control"
               value="{{ old('durasi_menit', $kuis->durasi_menit) }}" min="1" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nilai Lulus (0-100)</label>
        <input type="number" name="nilai_lulus" class="form-control"
               value="{{ old('nilai_lulus', $kuis->nilai_lulus) }}" min="0" max="100" required>
      </div>
    </div>

    <div style="display:flex;align-items:center;margin-top:1.5rem;">
      <a href="{{ route('admin.kuis.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Batal
      </a>
      <button type="submit" class="btn-save">
        <i class="bi bi-check-lg"></i> Update Kuis
      </button>
    </div>
  </form>
</div>
@endsection
