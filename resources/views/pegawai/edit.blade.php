@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Pegawai</h4>

    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $pegawai->nama) }}" required>
        </div>
        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $pegawai->no_hp) }}">
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pegawai->alamat) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <select name="jabatan" class="form-select">
                <option value="Kurir" {{ $pegawai->jabatan === 'Kurir' ? 'selected' : '' }}>Kurir</option>
                <option value="Admin" {{ $pegawai->jabatan === 'Admin' ? 'selected' : '' }}>Admin</option>
                <option value="Staff" {{ $pegawai->jabatan === 'Staff' ? 'selected' : '' }}>Staff</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $pegawai->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
