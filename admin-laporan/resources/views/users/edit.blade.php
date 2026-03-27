@extends('layouts.dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-semibold mb-1">Edit User</h5>
        <small class="text-muted">Ubah data user</small>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-light border">
        ← Kembali
    </a>
</div>

<div class="card border-0 shadow-sm card-custom">
    <div class="card-body">

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <!-- NAMA -->
                <div class="col-md-6 mb-3">
                    <label class="form-label small text-muted">Nama</label>
                    <input type="text" name="name"
                        class="form-control form-control-sm"
                        value="{{ $user->name }}"
                        required>
                </div>

                <!-- EMAIL -->
                <div class="col-md-6 mb-3">
                    <label class="form-label small text-muted">Email</label>
                    <input type="email" name="email"
                        class="form-control form-control-sm"
                        value="{{ $user->email }}"
                        required>
                </div>

                <!-- PASSWORD -->
                <div class="col-md-6 mb-3">
                    <label class="form-label small text-muted">
                        Password (opsional)
                    </label>
                    <input type="password" name="password"
                        class="form-control form-control-sm"
                        placeholder="Kosongkan jika tidak diubah">
                </div>

                <!-- ROLE -->
                <div class="col-md-6 mb-3">
                    <label class="form-label small text-muted">Role</label>
                    <select name="role"
                        class="form-select form-select-sm"
                        style="max-width: 200px;">

                        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>
                            Admin
                        </option>

                        <option value="user" {{ $user->role=='user'?'selected':'' }}>
                            User
                        </option>

                    </select>
                </div>

            </div>

            <!-- BUTTON -->
            <div class="text-end mt-3">
                <button class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Update
                </button>
            </div>

        </form>

    </div>
</div>

@endsection