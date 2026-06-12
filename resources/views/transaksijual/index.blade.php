@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-secondary">Log Aktivitas Transaksi Penjualan</h4>
    <a href="{{ route('transaksijual.create') }}" class="btn btn-primary px-4">+ Tambah Transaksi</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark-custom">
                <tr>
                    <th>No</th>
                    <th>Nama Petugas</th>
                    <th>Nama Pelanggan</th>
                    <th class="text-center">Mobil</th>
                    <th>Tanggal Jual</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $index => $t)
                <tr>
                    <td class="align-middle">{{ $index + 1 }}.</td>
                    <td class="align-middle">{{ $t->user->nama_petugas ?? 'N/A' }}</td>
                    <td class="align-middle">{{ $t->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                    <td class="align-middle"><small class="text-muted">{{ $t->mobil->merk ?? '' }} {{ $t->mobil->model ?? 'N/A' }}</small></td>
                    <td>{{ $t->tanggal_jual }}</td>
                    <td><span class="badge bg-secondary">{{ $t->jumlah_beli }} Unit</span></td>
                    <th class="align-middle">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</th>
                    <td class="text-center">
                        <form action="{{ route('transaksijual.destroy', $t->id) }}" method="POST" style="display:inline">
                            <a href="{{ route('transaksijual.edit', $t->id) }}" class="btn btn-sm btn-warning text-white px-3">Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger px-3" onclick="return confirm('Batalkan & hapus log transaksi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection