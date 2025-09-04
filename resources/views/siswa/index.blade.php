@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Daftar Siswa</h2>
        <a href="{{ route('siswa.create') }}" class="btn btn-success">Tambah Siswa</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Gender</th>
                <th>Kontak</th>
                <th>Email</th>
                <th>Status Lapor PKL</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswas as $siswa)
            <tr>
                <td>{{ $siswa->id }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->gender }}</td>
                <td>{{ $siswa->kontak }}</td>
                <td>{{ $siswa->email }}</td>
                <td>
                    @if($siswa->status_lapor_pkl)
                        <span class="badge bg-success">Sudah</span>
                    @else
                        <span class="badge bg-warning">Belum</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('siswa.show', $siswa->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($siswas->isEmpty())
            <tr>
                <td colspan="8" class="text-center">Data siswa kosong.</td>
            </tr>
            @endif
        </tbody>
    </table>
@endsection
