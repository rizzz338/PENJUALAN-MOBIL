@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-secondary">Data Stok Unit Mobil</h4>
    <a href="{{ route('mobil.create') }}" class="btn btn-primary px-4">+ Tambah Mobil</a>
</div>

<div class="card p-3">
    <table class="table table-hover align-middle">
        <thead class="table-dark-custom">
            <tr>
                <th>No</th>
                <th>Merk Mobil</th>
                <th>Model / Tipe</th>
                <th>Harga Satuan</th>
                <th>Sisa Stok</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mobils as $index => $m)
            <tr>
                <td class="align-middle">{{ $index + 1 }}.</td>
                <td><span class="align-middle">{{ $m->merk }}</span></td>
                <td class="align-middle">{{ $m->model }}</td>
                <td class="align-middle">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                <td>
                    @if($m->stok > 0)
                    <span class="badge bg-success px-3 py-2">{{ $m->stok }} Unit</span>
                    @else
                    <span class="badge bg-danger px-3 py-2">Habis</span>
                    @endif
                </td>
                <td class="text-center">
                    <form action="{{ route('mobil.destroy', $m->id) }}" method="POST" style="display:inline">
                        <a href="{{ route('mobil.edit', $m->id) }}" class="btn btn-sm btn-warning text-white px-3">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger px-3" onclick="return confirm('Hapus armada mobil ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection