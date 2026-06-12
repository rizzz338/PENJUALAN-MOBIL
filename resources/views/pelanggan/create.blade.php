@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Tambah Pelanggan Baru</h4>
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pembeli" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Alamat</label>
                    <input type="text" name="alamat" class="form-control" placeholder="Alamat lengkap rumah" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 08123xxx" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Simpan Data Pelanggan</button>
            </form>
        </div>
    </div>
</div>
@endsection