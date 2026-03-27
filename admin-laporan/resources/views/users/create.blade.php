@extends('layouts.dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-semibold mb-1">Tambah User</h5>
        <small class="text-muted">Tambahkan user baru ke sistem</small>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-light border">
        ← Kembali
    </a>
</div>

<div class="card shadow-sm border-0" style="border-radius:12px;">
    <div class="card-body p-4">

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- NAMA -->
                <div class="col-md-6">
                    <label class="form-label small text-muted">Nama</label>
                    <input type="text" name="name" class="form-control" value="" required>
                </div>

                <!-- EMAIL -->
                <div class="col-md-6">
                    <label class="form-label small text-muted">Email</label>
                    <input type="email" name="email" class="form-control" value="" required>
                </div>

                <!-- PASSWORD -->
                <div class="col-md-6">
                    <label class="form-label small text-muted">Password</label>
                    <input type="password" name="password" class="form-control" value="" required>
                </div>

                <!-- ROLE -->
                <div class="col-md-6">
    <label class="form-label">Role</label>

    <div style="max-width:180px;">
        <select name="role" class="form-select">
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>
    </div>

</div>

            </div>

            <div class="mt-4 d-flex justify-content-end">
                <button class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection