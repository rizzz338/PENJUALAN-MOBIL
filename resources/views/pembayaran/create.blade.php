@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Input Kuitansi Pembayaran</h4>
            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Nota Transaksi Penjualan</label>
                    <select name="transaksijual_id" class="form-select" required>
                        <option value="">-- Hubungkan ID Transaksi Pelanggan --</option>
                        @foreach ($transaksis as $t)
                        <option value="{{ $t->id }}">
                            Nota #{{ $t->id }} - {{ $t->pelanggan->nama_pelanggan ?? 'N/A' }} (Tagihan: Rp {{ number_format($t->total_harga, 0, ',', '.') }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_bayar" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Metode Pembayaran</label>
                    <select name="metode_bayar" class="form-select" required>
                        <option value="Tunai">Tunai / Cash</option>
                        <option value="Transfer">Transfer Bank</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Uang Pembayaran (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control" placeholder="Contoh: 150000000" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Simpan Pembayaran</button>
            </form>
        </div>
    </div>
</div>
@endsection