@extends('layouts.app')

@section('pageTitle', 'Data Pegawai')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/pegawai.css') }}">
@endsection

@section('content')
<div class="pegawai-container">
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-custom mb-3">+ Tambah Pegawai</a>

    <table class="table table-bordered table-hover pegawai-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No</th>
                <th>Alamat</th>
                <th>Description</th> <!-- Added column for Description -->
                <th width="160px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pegawai as $pgw)
                <tr>
                    <td>{{ $pgw->nama }}</td>
                    <td>{{ $pgw->no_hp }}</td>
                    <td>{{ $pgw->alamat }}</td>
                    <td>{{ $pgw->description ?? 'No description' }}</td> <!-- Show description or a default message -->
                    <td class="text-center">
                        <a href="{{ route('pegawai.edit', $pgw->id) }}" class="btn btn-warning btn-sm btn-custom">Edit</a>
                        <form action="{{ route('pegawai.destroy', $pgw->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pegawai ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-custom">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
