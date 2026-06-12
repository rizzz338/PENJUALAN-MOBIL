@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Edit Berkas Kuitansi</h4>
            <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Nota Transaksi Penjualan</label>
                    <select name="transaksijual_id" class="form-select" required>
                        @foreach ($transaksis as $t)
                        <option value="{{ $t->id }}" @selected($pembayaran->transaksijual_id == $t->id)>
                            Nota #{{ $t->id }} - {{ $t->pelanggan->nama_pelanggan ?? 'N/A' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="{{ $pembayaran->tanggal_bayar }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Metode Pembayaran</label>
                    <select name="metode_bayar" class="form-select" required>
                        <option value="Tunai" @selected($pembayaran->metode_bayar == 'Tunai')>Tunai / Cash</option>
                        <option value="Transfer" @selected($pembayaran->metode_bayar == 'Transfer')>Transfer Bank</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Uang Pembayaran (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control" value="{{ $pembayaran->jumlah_bayar }}" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Update Data Kuitansi</button>
            </form>
        </div>
    </div>
</div>
@endsection