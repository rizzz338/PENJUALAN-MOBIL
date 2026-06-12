@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-secondary">Riwayat Kelola Pembayaran Pelanggan</h4>
    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary px-4">+ Input Pembayaran</a>
</div>

<div class="card p-3">
    <table class="table table-hover align-middle">
        <thead class="table-dark-custom">
            <tr>
                <th>No</th>
                <th>Nota Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Pembayaran</th>
                <th>Metode Pembayaran</th>
                <th>Jumlah Pembayaran</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayarans as $index => $p)
            <tr>
                <td class="align-middle">{{ $index + 1 }}.</td>
                <td><span class="badge bg-dark">TRX-ID#{{ $p->transaksijual_id }}</span></td>
                <td class="align-middle">{{ $p->transaksijual->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                <td class="align-middle text-muted">{{ $p->tanggal_bayar }}</td>
                <td>
                    <span class="badge {{ $p->metode_bayar == 'Tunai' ? 'bg-success' : 'bg-info text-white' }} px-3 py-1">
                        {{ $p->metode_bayar }}
                    </span>
                </td>
                <th class="align-middle">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</th>
                <td class="text-center">
                    <form action="{{ route('pembayaran.destroy', $p->id) }}" method="POST" style="display:inline">
                        <a href="{{ route('pembayaran.edit', $p->id) }}" class="btn btn-sm btn-warning text-white px-3">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger px-3" onclick="return confirm('Hapus berkas pembayaran ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection