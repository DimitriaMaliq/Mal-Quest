@extends('admin.layout')
@section('page-title', 'Kelola Materi')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-journal-richtext me-2" style="color:#2D6BE4;"></i>Kelola Materi</div>
  <a href="{{ route('admin.materi.create') }}" class="btn-add">
    <i class="bi bi-plus-lg"></i> Tambah Materi
  </a>
</div>

<div class="table-card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Materi</th>
          <th>Ikon</th>
          <th>Warna</th>
          <th>Jumlah Kuis</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($materis as $i => $m)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><span style="font-weight:700;">{{ $m->nama }}</span></td>
          <td><i class="bi {{ $m->ikon }}" style="font-size:1.2rem;color:#2D6BE4;"></i></td>
          <td>
            <div style="display:flex;align-items:center;gap:.5rem;">
              <div style="width:20px;height:20px;border-radius:6px;background:{{ $m->warna }};"></div>
              <span style="font-size:.75rem;color:#7B91B0;">{{ $m->warna }}</span>
            </div>
          </td>
          <td><span class="badge badge-blue">{{ $m->kuis_count }} Kuis</span></td>
          <td>
            <div style="display:flex;gap:.4rem;">
              <a href="{{ route('admin.materi.edit', $m) }}" class="btn-edit">
                <i class="bi bi-pencil-fill"></i> Edit
              </a>
              <form action="{{ route('admin.materi.destroy', $m) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus materi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del">
                  <i class="bi bi-trash-fill"></i> Hapus
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;padding:2rem;color:#7B91B0;">
            <i class="bi bi-inbox-fill" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
            Belum ada materi
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
