@extends('layouts.app')

@section('pageTitle', 'Kelola Laundry - Selesai Diantar')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <form action="{{ route('customers.selesaiDiantarList') }}" method="GET" class="d-flex align-items-center gap-2" style="width: 400px;">
            <div class="flex-grow-1 position-relative">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control search-input" placeholder="Cari Pelanggan">
                <span class="position-absolute top-50 end-0 translate-middle-y pe-3 text-muted">
                    <i class="bi bi-search"></i>
                </span>
            </div>
            <select name="sort" class="form-select filter-select" onchange="this.form.submit()">
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Paling Baru</option>
                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Paling Lama</option>
            </select>
        </form>
    </div>

    {{-- Tab Navigasi --}}
    <div class="card mb-4 shadow-sm laundry-tab-card">
        <div class="card-body p-0">
            <div class="laundry-tabs">
                <a href="{{ route('customers.proses') }}" class="laundry-tab {{ request()->routeIs('customers.proses') ? 'active' : '' }}">Proses</a>
                <a href="{{ route('customers.selesaiList') }}" class="laundry-tab {{ request()->routeIs('customers.selesaiList') ? 'active' : '' }}">Selesai</a>
                <a href="{{ route('customers.antarList') }}" class="laundry-tab {{ request()->routeIs('customers.antarList') ? 'active' : '' }}">Antar</a>
                <a href="{{ route('customers.selesaiDiantarList') }}" class="laundry-tab tab-selesai-diantar {{ request()->routeIs('customers.selesaiDiantarList') ? 'active' : '' }}">Selesai Diantar</a>
                <a href="{{ route('customers.selesaiDiambilList') }}" class="laundry-tab {{ request()->routeIs('customers.selesaiDiambilList') ? 'active' : '' }}">Selesai Diambil</a>                
            </div>
        </div>
    </div>

    {{-- Tabel Laundry --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Icon</th>
                        <th>Nama</th>
                        <th>Layanan</th>
                        <th>Item</th>
                        <th>Tanggal Masuk</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            {{-- Icon --}}
                            <td>
                                <img src="{{ asset('img/laundry-basket.png') }}" width="50" alt="Icon Laundry">
                            </td>

                            {{-- Nama --}}
                            <td>{{ $customer->name }}</td>

                            {{-- Layanan --}}
                            <td>{{ $customer->service_type }}</td>

                            {{-- Item --}}
                            <td class="text-start">
                                @if (!empty($customer->laundry_items))
                                    <ul class="mb-0 ps-3">
                                        @foreach ($customer->laundry_items as $item => $quantity)
                                            @if ($quantity > 0)
                                                <li>
                                                    {{ ucwords(str_replace('_', ' ', $item)) }}:
                                                    {{ $quantity }} {{ $item === 'pakaian' ? 'Kg' : 'pcs' }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Tanggal Masuk --}}
                            <td>{{ \Carbon\Carbon::parse($customer->entry_date)->translatedFormat('d F Y') }}</td>

                            {{-- Total --}}
                            <td>Rp {{ number_format($customer->total_price, 0, ',', '.') }}</td>

                            {{-- Status --}}
                            <td>
                                <span class="badge bg-green-soft">{{ $customer->status }}</span>
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <a href="{{ route('customers.showselesai', $customer->id) }}" class="btn btn-outline-secondary btn-sm">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada laundry yang selesai diantar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection