@extends('admin.layout')
@section('page-title', 'Edit Soal')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-pencil-fill me-2" style="color:#2D6BE4;"></i>Edit Soal</div>
</div>

<div class="form-card" style="max-width:720px;">
  <form action="{{ route('admin.soal.update', $soal) }}" method="POST">
    @csrf @method('PUT')

    <div class="form-group">
      <label class="form-label">Kuis</label>
      <select name="kuis_id" class="form-control" required>
        @foreach($kuis as $k)
        <option value="{{ $k->id }}" {{ old('kuis_id', $soal->kuis_id) == $k->id ? 'selected' : '' }}>
          {{ $k->materi->nama }} – {{ $k->judul }}
        </option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label class="form-label">Pertanyaan</label>
      <textarea name="pertanyaan" class="form-control" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
    </div>

    <div class="form-group">
      <label class="form-label">Pilihan Jawaban</label>
      <div style="display:flex;flex-direction:column;gap:.6rem;">
        @foreach(['A','B','C','D'] as $huruf)
        <div style="display:flex;align-items:center;gap:.75rem;">
          <div style="width:32px;height:32px;border-radius:8px;background:#EBF4FF;color:#2D6BE4;font-weight:700;font-size:.82rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            {{ $huruf }}
          </div>
          <input type="text" name="pilihan_{{ strtolower($huruf) }}"
                 class="form-control"
                 value="{{ old('pilihan_'.strtolower($huruf), $soal->pilihan[$huruf] ?? '') }}" required>
        </div>
        @endforeach
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
      <div class="form-group">
        <label class="form-label">Jawaban Benar</label>
        <select name="jawaban_benar" class="form-control" required>
          @foreach(['A','B','C','D'] as $huruf)
          <option value="{{ $huruf }}" {{ old('jawaban_benar', $soal->jawaban_benar) == $huruf ? 'selected' : '' }}>
            {{ $huruf }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Poin</label>
        <input type="number" name="poin" class="form-control"
               value="{{ old('poin', $soal->poin) }}" min="1" required>
      </div>
    </div>

    <div style="display:flex;align-items:center;margin-top:1.5rem;">
      <a href="{{ route('admin.soal.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Batal
      </a>
      <button type="submit" class="btn-save">
        <i class="bi bi-check-lg"></i> Update Soal
      </button>
    </div>
  </form>
</div>
@endsection
