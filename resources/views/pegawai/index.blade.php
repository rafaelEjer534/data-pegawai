@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Pegawai</h2>
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">Tambah Pegawai</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Tanggal Masuk</th>
                <th>Alamat</th>
                <th>Gaji</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pegawais as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->jabatan }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->telepon }}</td>
                <td>{{ $p->tanggal_masuk }}</td>
                <td>{{ $p->alamat }}</td>
                <td>{{ $p->gaji }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
