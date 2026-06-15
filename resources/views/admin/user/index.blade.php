@extends('admin.layout')
@section('page-title', 'Kelola User')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-people-fill me-2" style="color:#2D6BE4;"></i>Kelola User/Siswa</div>
</div>

<div class="table-card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Role</th>
          <th>Bergabung</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $i => $u)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:.65rem;">
              <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#2D6BE4,#6CB4EE);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.8rem;flex-shrink:0;">
                {{ strtoupper(substr($u->name, 0, 1)) }}
              </div>
              <span style="font-weight:700;">{{ $u->name }}</span>
            </div>
          </td>
          <td style="color:#7B91B0;">{{ $u->email }}</td>
          <td>
            <span class="badge {{ $u->role === 'admin' ? 'badge-red' : 'badge-green' }}">
              <i class="bi {{ $u->role === 'admin' ? 'bi-shield-fill' : 'bi-person-fill' }}"></i>
              {{ ucfirst($u->role) }}
            </span>
          </td>
          <td style="color:#7B91B0;font-size:.78rem;">{{ $u->created_at->format('d M Y') }}</td>
          <td>
            <div style="display:flex;gap:.4rem;">
              <a href="{{ route('admin.user.edit', $u) }}" class="btn-edit">
                <i class="bi bi-pencil-fill"></i> Edit
              </a>
              @if($u->id !== auth()->id())
              <form action="{{ route('admin.user.destroy', $u) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus user ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del">
                  <i class="bi bi-trash-fill"></i> Hapus
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;padding:2rem;color:#7B91B0;">
            Belum ada user
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
