@extends('layouts.dashboard')

@section('content')

<div class="row">

    <!-- LEFT MENU -->
    <div class="col-12">

    <!-- PROFILE -->
    <div class="settings-card">
        <h6 class="title">Profile</h6>

        <div class="row">
            <div class="col-md-6">
                <label>Nama</label>
                <input type="text" class="input-modern" value="Muhammad Radityo">
            </div>

            <div class="col-md-6">
                <label>Email</label>
                <input type="text" class="input-modern" value="admin@trakindo.co.id">
            </div>
        </div>

        <button class="btn-save mt-3">Simpan</button>
    </div>

    <!-- SECURITY -->
    <div class="settings-card mt-3">
        <h6 class="title">Security</h6>

        <input type="password" class="input-modern mb-2" placeholder="Password Lama">
        <input type="password" class="input-modern mb-2" placeholder="Password Baru">
        <input type="password" class="input-modern" placeholder="Konfirmasi Password">

        <button class="btn-danger-modern mt-3">Update Password</button>
    </div>

    <!-- SYSTEM -->
    <div class="settings-card mt-3">
        <h6 class="title">System Settings</h6>

        <label class="mb-1">Format Mata Uang</label>
        <select class="input-modern">
            <option>Rp (Indonesia)</option>
            <option>$ (USD)</option>
        </select>
    </div>

</div>

</div>

@endsection