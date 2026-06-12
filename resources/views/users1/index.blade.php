@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-secondary">Data Petugas (Users)</h4>
    <a href="{{ route('users1.create') }}" class="btn btn-primary px-4">+ Tambah Petugas</a>
</div>

<div class="card p-3">
    <table class="table table-hover align-middle">
        <thead class="table-dark-custom">
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama Petugas</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $u)
            <tr>
                <td class="align-middle">{{ $index + 1 }}.</td>
                <td class="align-middle">{{ $u->username }}</td>
                <td class="align-middle">{{ $u->nama_petugas }}</td>
                <td class="text-center">
                    <form action="{{ route('users1.destroy', $u->id) }}" method="POST" style="display:inline">
                        <a href="{{ route('users1.edit', $u->id) }}" class="btn btn-sm btn-warning text-white px-3">Edit</a>
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger px-3" onclick="return confirm('Hapus petugas ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection