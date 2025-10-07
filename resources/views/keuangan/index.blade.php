@extends('layouts.app')

@section('pageTitle', 'Kelola Keuangan')

@section('content')
<div class="keuangan-container">

    <form method="GET" action="{{ route('keuangan.index') }}" class="search-sort-form">
        <input type="text" name="search" class="search-input" placeholder="Cari nama pelanggan..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <h5 class="total-pemasukan">Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}</h5>

    <div class="table-container">
        <div class="table-title">Data Transaksi</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $cust)
                    <tr>
                        <td>{{ $cust->name }}</td>
                        <td>{{ $cust->entry_date }}</td>
                        <td>{{ $cust->service_type }}</td>
                        <td>{{ $cust->weight }} kg</td>
                        <td>Rp {{ number_format($cust->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $cust->payment_status === 'Sudah Dibayar' ? 'payment-lunas' : 'payment-belum' }}">
                                {{ $cust->payment_status === 'Sudah Dibayar' ? 'LUNAS' : 'BELUM' }}
                            </span>                            
                        </td>
                        <td>
                            @if ($cust->payment_status !== 'Sudah Dibayar')
                                <form action="{{ route('keuangan.paid', $cust->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-sm btn-success custom-btn">Tandai Lunas</button>
                                </form>
                            @else
                                <form action="{{ route('keuangan.unpaid', $cust->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-sm btn-warning custom-btn">Batalkan</button>
                                </form>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('keuangan.detail', $cust->id) }}" class="btn btn-sm btn-dark detail-btn">Cek Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>            
        </table>
    </div>
</div>
@endsection
