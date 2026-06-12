@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('transaksijual.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Proses Transaksi Baru</h4>
            <form action="{{ route('transaksijual.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Petugas Operasional</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">-- Pilih Petugas --</option>
                        @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->nama_petugas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pelanggan / Pembeli</label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Armada Mobil (Pilihan Model)</label>
                    <select name="mobil_id" class="form-select" required>
                        <option value="">-- Pilih Unit Mobil --</option>
                        @foreach ($mobils as $m)
                        <option value="{{ $m->id }}">{{ $m->merk }} {{ $m->model }} (Sisa Stok: {{ $m->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Pembelian</label>
                    <input type="date" name="tanggal_jual" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Pembelian (Unit)</label>
                    <input type="number" name="jumlah_beli" class="form-control" placeholder="Jumlah kuantitas" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Proses Simpan Transaksi</button>
            </form>
        </div>
    </div>
</div>
@endsection