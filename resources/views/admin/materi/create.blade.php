@extends('admin.layout')
@section('page-title', 'Tambah Materi')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-plus-circle-fill me-2" style="color:#2D6BE4;"></i>Tambah Materi</div>
</div>

<div class="form-card">
  <form action="{{ route('admin.materi.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label class="form-label">Nama Materi</label>
      <input type="text" name="nama" class="form-control" placeholder="contoh: Matematika" value="{{ old('nama') }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Pilih Ikon</label>
      <input type="hidden" name="ikon" id="ikonInput" value="{{ old('ikon', 'bi-book-fill') }}" required>

      <div style="display:flex;flex-wrap:wrap;gap:.6rem;margin-top:.5rem;">
        @php
          $icons = [
            'bi-calculator-fill'   => 'Kalkulator',
            'bi-book-fill'         => 'Buku',
            'bi-pencil-fill'       => 'Pensil',
            'bi-bank'              => 'Bank/PKN',
            'bi-globe-americas'    => 'Globe',
            'bi-translate'         => 'Bahasa',
            'bi-flask-fill'        => 'Sains',
            'bi-music-note-beamed' => 'Musik',
            'bi-palette-fill'      => 'Seni',
            'bi-cpu-fill'          => 'TIK',
            'bi-heart-pulse-fill'  => 'Kesehatan',
            'bi-tree-fill'         => 'Lingkungan',
            'bi-stars'             => 'Bintang',
            'bi-graph-up'          => 'Statistik',
            'bi-lightbulb-fill'    => 'Ide',
          ];
        @endphp

        @foreach($icons as $class => $label)
        <div class="icon-option" data-icon="{{ $class }}"
          onclick="selectIcon('{{ $class }}')"
          title="{{ $label }}"
          style="width:52px;height:52px;border-radius:12px;border:2px solid #D9E8F8;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:1.4rem;transition:all .2s;background:white;">
          <i class="bi {{ $class }}"></i>
        </div>
        @endforeach
      </div>

      <div style="margin-top:.6rem;font-size:.8rem;color:#7B91B0;">
        Terpilih: <strong id="ikonLabel">bi-book-fill</strong>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Warna (HEX)</label>
      <div style="display:flex;gap:.75rem;align-items:center;">
        <input type="color" id="warnaColor" name="warna" value="{{ old('warna', '#2D6BE4') }}"
               style="width:48px;height:40px;border:2px solid #D9E8F8;border-radius:10px;cursor:pointer;padding:2px;">
        <input type="text" id="warnaText" class="form-control" value="{{ old('warna', '#2D6BE4') }}"
               placeholder="#2D6BE4" style="max-width:150px;"
               oninput="document.getElementById('warnaColor').value=this.value">
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Deskripsi <span style="color:#7B91B0;font-weight:400;">(opsional)</span></label>
      <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat materi...">{{ old('deskripsi') }}</textarea>
    </div>

    <div style="display:flex;align-items:center;margin-top:1.5rem;">
      <a href="{{ route('admin.materi.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Batal
      </a>
      <button type="submit" class="btn-save">
        <i class="bi bi-check-lg"></i> Simpan Materi
      </button>
    </div>
  </form>
</div>

@push('scripts')
<script>
  // Sync color picker & text
  document.getElementById('warnaColor').addEventListener('input', function() {
    document.getElementById('warnaText').value = this.value;
  });

  // Icon selector
  function selectIcon(iconClass) {
    document.getElementById('ikonInput').value = iconClass;
    document.getElementById('ikonLabel').textContent = iconClass;

    document.querySelectorAll('.icon-option').forEach(el => {
      el.style.borderColor = '#D9E8F8';
      el.style.background = 'white';
      el.style.color = 'inherit';
    });

    const selected = document.querySelector(`.icon-option[data-icon="${iconClass}"]`);
    selected.style.borderColor = '#2D6BE4';
    selected.style.background = '#EEF4FF';
    selected.style.color = '#2D6BE4';
  }

  // Highlight default selected icon on load
  selectIcon(document.getElementById('ikonInput').value);
</script>
@endpush
@endsection
