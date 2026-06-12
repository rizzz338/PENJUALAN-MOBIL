@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('mobil.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Tambah Armada Mobil</h4>
            <form action="{{ route('mobil.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Merk Mobil</label>
                    <input type="text" name="merk" class="form-control" placeholder="Contoh: Honda, Toyota, Suzuki" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Model / Tipe</label>
                    <input type="text" name="model" class="form-control" placeholder="Contoh: Civic Turbo, Avanza Veloz" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga Mobil (Rupiah)</label>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 350000000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Stok Masuk</label>
                    <input type="number" name="stok" class="form-control" placeholder="Contoh: 5" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Simpan Data Mobil</button>
            </form>
        </div>
    </div>
</div>
@endsection