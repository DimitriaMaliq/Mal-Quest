@extends('admin.layout')
@section('page-title', 'Kelola Kuis')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-controller me-2" style="color:#2D6BE4;">
    </i>Kelola Kuis</div>
  <a href="{{ route('admin.kuis.create') }}" class="btn-add">
    <i class="bi bi-plus-lg"></i> Tambah Kuis
  </a>
</div>

<div class="table-card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Judul Kuis</th>
          <th>Materi</th>
          <th>Durasi</th>
          <th>Nilai Lulus</th>
          <th>Jumlah Soal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($kuis as $i => $k)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><span style="font-weight:700;">{{ $k->judul }}</span></td>
          <td><span class="badge badge-blue">{{ $k->materi->nama }}</span></td>
          <td><span class="badge badge-yellow"><i class="bi bi-clock"></i> {{ $k->durasi_menit }} menit</span></td>
          <td><span class="badge badge-green">{{ $k->nilai_lulus }}</span></td>
          <td><span class="badge badge-blue">{{ $k->soals_count }} Soal</span></td>
         <td>
            <form action="{{ route('admin.kuis.destroy', $k) }}" method="POST"
                onsubmit="return confirm('Yakin hapus kuis ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del">
                    <i class="bi bi-trash-fill"></i> Hapus
                </button>
            </form>
        </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:2rem;color:#7B91B0;">
            <i class="bi bi-inbox-fill" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
            Belum ada kuis
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
