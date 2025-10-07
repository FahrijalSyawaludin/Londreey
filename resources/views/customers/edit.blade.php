@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer-edit.css') }}">
@endpush

@section('pageTitle', 'Edit Data Pelanggan')

@section('content')
    <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="customer-edit-form">
        @csrf
        @method('PUT')

        <h1>Edit Data Pelanggan</h1>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Pelanggan</label>
            <input type="text" name="name" id="name" class="form-control" 
                   value="{{ old('name', $customer->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="service_type" class="form-label">Jenis Layanan</label>
            <select name="service_type" id="service_type" class="form-select" required>
                <option value="Regular" {{ old('service_type', $customer->service_type) == 'Regular' ? 'selected' : '' }}>Reguler</option>
                <option value="Express" {{ old('service_type', $customer->service_type) == 'Express' ? 'selected' : '' }}>Express</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="pickup" class="form-label">Layanan Antar Jemput</label>
            <select name="pickup" id="pickup" class="form-select" required>
                <option value="0" {{ old('pickup', $customer->pickup) == 0 ? 'selected' : '' }}>Tidak</option>
                <option value="1" {{ old('pickup', $customer->pickup) == 1 ? 'selected' : '' }}>Ya (Antar Jemput)</option>
            </select>
        </div>               

        <div class="mb-3">
            <label for="entry_date" class="form-label">Tanggal Masuk</label>
            <input type="date" name="entry_date" id="entry_date" class="form-control"
                   value="{{ old('entry_date', $customer->entry_date) }}" required>
        </div>

        <div class="mb-3">
            <label for="weight" class="form-label">Berat Cucian (Kg)</label>
            <input type="number" step="0.1" name="weight" id="weight" class="form-control"
                   value="{{ old('weight', $customer->weight) }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="Diproses" {{ old('status', $customer->status) == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Selesai" {{ old('status', $customer->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Diantar" {{ old('status', $customer->status) == 'Diantar' ? 'selected' : '' }}>Diantar</option>
                <option value="Selesai Diantar" {{ old('status', $customer->status) == 'Selesai Diantar' ? 'selected' : '' }}>Selesai Diantar</option>
                <option value="Selesai Diambil" {{ old('status', $customer->status) == 'Selesai Diambil' ? 'selected' : '' }}>Selesai Diambil</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Catatan (Opsional)</label>
            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes', $customer->notes) }}</textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">← Batal</a>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
    </form>
@endsection
