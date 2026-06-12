@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="{{ route('transaksijual.index') }}" class="btn btn-sm btn-light border px-3">⬅️ Kembali</a>
        </div>
        <div class="card p-4">
            <h4 class="fw-bold text-secondary mb-4 text-center">Edit Data Transaksi</h4>
            <form action="{{ route('transaksijual.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Petugas Operasional</label>
                    <select name="user_id" class="form-select" required>
                        <option value="" disabled {{ is_null($transaksi->user_id) ? 'selected' : '' }}>-- Pilih Petugas --</option>
                        @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected(old('user_id', $transaksi->user_id) == $u->id)>
                            {{ $u->nama_petugas }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pelanggan / Pembeli</label>
                    <select name="pelanggan_id" class="form-select" required>
                        @foreach ($pelanggans as $p)
                        <option value="{{ $p->id }}" @selected($transaksi->pelanggan_id == $p->id)>{{ $p->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Armada Mobil</label>
                    <select name="mobil_id" class="form-select" required>
                        @foreach ($mobils as $m)
                        <option value="{{ $m->id }}" @selected($transaksi->mobil_id == $m->id)>{{ $m->merk }} {{ $m->model }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Pembelian</label>
                    <input type="date" name="tanggal_jual" class="form-control" value="{{ $transaksi->tanggal_jual }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Pembelian (Unit)</label>
                    <input type="number" name="jumlah_beli" class="form-control" value="{{ $transaksi->jumlah_beli }}" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Simpan Perubahan Data</button>
            </form>
        </div>
    </div>
</div>
@endsection