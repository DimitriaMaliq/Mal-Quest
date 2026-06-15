@extends('admin.layout')
@section('page-title', 'Edit User')

@section('content')
<div class="page-header">
  <div class="page-title"><i class="bi bi-pencil-fill me-2" style="color:#2D6BE4;"></i>Edit User</div>
</div>

<div class="form-card">
  <form action="{{ route('admin.user.update', $user) }}" method="POST">
    @csrf @method('PUT')

    <div class="form-group">
      <label class="form-label">Nama</label>
      <input type="text" name="name" class="form-control"
             value="{{ old('name', $user->name) }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control"
             value="{{ old('email', $user->email) }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Role</label>
      <select name="role" class="form-control" required>
        <option value="siswa"  {{ old('role', $user->role) == 'siswa'  ? 'selected' : '' }}>Siswa</option>
        <option value="admin"  {{ old('role', $user->role) == 'admin'  ? 'selected' : '' }}>Admin</option>
      </select>
    </div>

    <div style="display:flex;align-items:center;margin-top:1.5rem;">
      <a href="{{ route('admin.user.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Batal
      </a>
      <button type="submit" class="btn-save">
        <i class="bi bi-check-lg"></i> Update User
      </button>
    </div>
  </form>
</div>
@endsection
