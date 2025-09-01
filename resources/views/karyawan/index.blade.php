@extends('dashboard.template.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Daftar Peminjam</h1>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">Tambah Peminjam</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($karyawans as $index => $karyawan)
                <tr>
                    <td>{{ $karyawans->firstItem() + $index }}</td>
                    <td>{{ $karyawan->email }}</td>
                    <td>{{ $karyawan->no_hp }}</td>
                    <td>
                        <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus Peminjam ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data Peminjam</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $karyawans->links() }}
</div>
@endsection
