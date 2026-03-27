@extends('layouts.dashboard')

@section('content')

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-semibold mb-1">User Management</h5>
        <small class="text-muted">Kelola user, role dan akses sistem</small>
    </div>

    <a href="{{ route('users.create') }}" class="btn btn-primary px-3 shadow-sm">
        <i class="fas fa-user-plus me-2"></i>Tambah User
    </a>
</div>

<!-- FILTER -->
<div class="card border-0 shadow-sm mb-4 card-custom">
    <div class="card-body">

        <form method="GET">
            <div class="filter-wrapper">

                <!-- SEARCH -->
                <div class="filter-item search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search"
                        placeholder="Cari nama / email..."
                        value="{{ request('search') }}">
                </div>

                <!-- ROLE -->
                <div class="filter-item">
                    <select name="role" class="filter-select">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role')=='admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ request('role')=='user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>

                <!-- ACTION -->
                <div class="filter-action">
                    <button class="btn-filter">Filter</button>

                    <a href="{{ route('users.index') }}" class="btn-reset">
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- TABLE -->
<div class="card border-0 shadow-sm card-custom">
    <div class="card-body p-0">

        <table class="table align-middle mb-0">

            <thead class="bg-light text-muted table-header">
                <tr>
                    <th width="50">No</th>
                    <th>User</th>
                    <th>Email</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="table-body">

                @forelse($users as $user)
                <tr class="table-row">

                    <!-- NO -->
                    <td class="text-muted">
                        {{ $loop->iteration }}
                    </td>

                    <!-- USER -->
                    <td>
                        <div>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <small class="text-muted">ID: {{ $user->id }}</small>
                        </div>
                    </td>

                    <!-- EMAIL -->
                    <td class="text-muted">
                        {{ $user->email }}
                    </td>

                    <!-- ROLE -->
                    <td class="text-center">
                        <span class="badge-role 
                            {{ $user->role == 'admin' ? 'admin' : 'user' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <!-- STATUS -->
                    <td class="text-center">
                        <span class="badge-status active">
                            Active
                        </span>
                    </td>

                    <!-- AKSI -->
                    <td class="text-center">
    <div class="d-flex justify-content-center">

        <!-- EDIT -->
<a href="{{ route('users.edit', $user->id) }}"
   class="btn btn-sm btn-light action-btn me-2">
    <i class="fas fa-pen"></i>
</a>

<!-- DELETE -->
<form action="{{ route('users.destroy',$user->id) }}"
      method="POST"
      onsubmit="return confirm('Yakin hapus user ini?')"
      class="d-inline">
    @csrf
    @method('DELETE')

    <button type="submit"
            class="btn btn-sm btn-light action-btn text-danger">
        <i class="fas fa-trash"></i>
    </button>
</form>

    </div>
</td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-users mb-2 icon-empty"></i><br>
                        Belum ada user
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection