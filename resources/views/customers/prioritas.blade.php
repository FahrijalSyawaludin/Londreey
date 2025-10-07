@extends('layouts.app')

@section('pageTitle', 'Data Prioritas Pelanggan')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <form class="row g-3 mb-3" method="GET" action="{{ route('customers.prioritas') }}">
                <div class="col-md-6">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari Pelanggan">
                </div>
                <div class="col-md-4">
                    <select name="sort" class="form-select">
                        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Paling Baru</option>
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Paling Lama</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <h5 class="fw-bold text-center mt-4">Pelanggan Express</h5>

            <div class="table-responsive">
                <table class="table table-striped table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal Masuk</th>
                            <th>Estimasi Selesai</th>
                            <th>Jenis Layanan</th>
                            <th>Berat</th>
                            <th>Subtotal</th>
                            <th>Diskon</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr class="{{ $customer->discount_applied ? 'row-diskon' : '' }}">
                                <td>{{ $customer->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($customer->entry_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($customer->entry_date)->addDay()->format('d/m/Y') }}</td>
                                <td>{{ $customer->service_type }}</td>
                                <td>{{ $customer->weight }} kg</td>
                                <td>
                                    Rp. {{ number_format($customer->total_price, 0, ',', '.') }}
                                    @if ($customer->discount_applied)
                                        <br><small class="text-success">(Diskon 30%)</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($customer->discount_applied)
                                        <span class="badge-diskon">Diskon 30%</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
