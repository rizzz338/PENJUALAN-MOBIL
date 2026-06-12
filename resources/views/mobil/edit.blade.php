@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('mobil.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Edit Spesifikasi & Stok Mobil</h4>
            <form action="{{ route('mobil.update', $mobil->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Merk Mobil</label>
                    <input type="text" name="merk" class="form-control" value="{{ $mobil->merk }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Model / Tipe</label>
                    <input type="text" name="model" class="form-control" value="{{ $mobil->model }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga Jual (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ $mobil->harga }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ $mobil->stok }}" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Update Informasi Mobil</button>
            </form>
        </div>
    </div>
</div>
@endsection