@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-secondary">Data Pelanggan</h4>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary px-4">+ Tambah Pelanggan</a>
</div>

<div class="card p-3">
    <table class="table table-hover align-middle">
        <thead class="table-dark-custom">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelanggans as $index => $p)
            <tr>
                <td class="align-middle">{{ $index + 1 }}</td>
                <td class="align-middle">{{ $p->nama_pelanggan }}</td>
                <td class="align-middle">{{ $p->alamat }}</td>
                <td class="align-middle">{{ $p->no_telp }}</td>
                <td class="text-center">
                    <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST">
                        <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pelanggan ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection