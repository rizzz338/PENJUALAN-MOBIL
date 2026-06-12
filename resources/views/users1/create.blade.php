@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('users1.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Tambah Petugas Baru</h4>
            <form action="{{ route('users1.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username unik" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap Petugas</label>
                    <input type="text" name="nama_petugas" class="form-control" placeholder="Masukkan nama petugas" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="******" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Simpan Petugas</button>
            </form>
        </div>
    </div>
</div>
@endsection