@extends('admin.layout')
@section('page-title', 'Kelola Soal')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-patch-question-fill me-2" style="color:#2D6BE4;"></i>Kelola Soal</div>
  <a href="{{ route('admin.soal.create') }}" class="btn-add">
    <i class="bi bi-plus-lg"></i> Tambah Soal
  </a>
</div>

<div class="table-card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Pertanyaan</th>
          <th>Kuis</th>
          <th>Materi</th>
          <th>Jawaban</th>
          <th>Poin</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($soals as $i => $s)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td style="max-width:250px;">
            <span style="font-weight:600;">{{ Str::limit($s->pertanyaan, 60) }}</span>
          </td>
          <td><span class="badge badge-blue">{{ $s->kuis->judul }}</span></td>
          <td><span class="badge badge-green">{{ $s->kuis->materi->nama }}</span></td>
          <td>
            <span class="badge badge-yellow">{{ $s->jawaban_benar }}</span>
          </td>
          <td><span class="badge badge-blue">{{ $s->poin }} poin</span></td>
          <td>
            <div style="display:flex;gap:.4rem;">
              <a href="{{ route('admin.soal.edit', $s) }}" class="btn-edit">
                <i class="bi bi-pencil-fill"></i> Edit
              </a>
              <form action="{{ route('admin.soal.destroy', $s) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus soal ini?')">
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
          <td colspan="7" style="text-align:center;padding:2rem;color:#7B91B0;">
            <i class="bi bi-inbox-fill" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
            Belum ada soal
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
