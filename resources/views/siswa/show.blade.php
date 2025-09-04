@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <h2>Detail Siswa</h2>

    <div class="card">
        <div class="card-body">
            @if($siswa->foto)
                <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto Siswa" class="img-thumbnail mb-3" style="max-width: 200px;">
            @endif

            <p><strong>Nama:</strong> {{ $siswa->nama }}</p>
            <p><strong>NIS:</strong> {{ $siswa->nis }}</p>
            <p><strong>Gender:</strong> {{ $siswa->gender }}</p>
            <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>
            <p><strong>Kontak:</strong> {{ $siswa->kontak }}</p>
            <p><strong>Email:</strong> {{ $siswa->email }}</p>
            <p><strong>Status Lapor PKL:</strong> 
                @if($siswa->status_lapor_pkl)
                    <span class="badge bg-success">Sudah</span>
                @else
                    <span class="badge bg-warning">Belum</span>
                @endif
            </p>

            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>
@endsection
