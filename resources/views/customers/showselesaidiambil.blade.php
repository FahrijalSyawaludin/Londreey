@extends('layouts.app')

@section('pageTitle', 'Detail Laundry - Selesai Diambil')

@section('content')
<div class="container px-2 px-md-4">
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body py-4 px-4">
            <h4 class="mb-4 fw-bold text-success">
                <i class="bi bi-person-check-fill me-2"></i>Detail Laundry Selesai Diambil
            </h4>

            <div class="row gy-3">
                <div class="col-md-6">
                    <div class="text-muted small">Nama Pelanggan</div>
                    <div class="fw-semibold fs-5">{{ $customer->name }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Jenis Layanan</div>
                    <div class="fw-semibold fs-5">{{ $customer->service_type }}</div>
                </div>
                
                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Masuk</div>
                    <div class="fw-semibold fs-5">{{ \Carbon\Carbon::parse($customer->entry_date)->translatedFormat('d F Y') }}</div>
                </div>

                    @php
                    $serviceRates = [
                        'Regular' => 6000,
                        'Express' => 8000,
                        'Kilat' => 10000,
                    ];

                    $hargaPerKg = $serviceRates[$customer->service_type] ?? 0;

                    $itemRates = [
                        'pakaian' => $hargaPerKg,
                        'sepatu' => 10000,
                        'boneka kecil' => 10000,
                        'boneka besar' => 20000,
                        'tas' => 10000,
                        'selimut kecil' => 10000,
                        'selimut besar' => 20000,
                        'sprei kecil' => 5000,
                        'sprei besar' => 10000,
                    ];
                @endphp
                
                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-muted small">Harga Total</div>
                        <div class="fw-semibold fs-5 text-success">
                            Rp. {{ number_format($customer->total_price, 0, ',', '.') }}
                        </div>
                            @foreach ($customer->laundry_items as $item => $qty)
                                @if ($qty > 0)
                                    <div>
                                        {{ ucwords($item) }}: 
                                        @if ($item === 'pakaian')
                                            {{ $qty }} kg x Rp {{ number_format($itemRates[$item], 0, ',', '.') }} = Rp. 
                                            {{ number_format($itemRates[$item] * $qty, 0, ',', '.') }}
                                        @else
                                            {{ $qty }} pcs x Rp {{ number_format($itemRates[$item], 0, ',', '.') }} = Rp. 
                                            {{ number_format($itemRates[$item] * $qty, 0, ',', '.') }}
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                    </div>
                </div>

                @if ($customer->updated_at)
                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Diambil</div>
                    <div class="fw-semibold fs-5">{{ \Carbon\Carbon::parse($customer->updated_at)->translatedFormat('d F Y H:i') }}</div>
                </div>
                @endif

                <div class="col-md-6">
                    <div class="text-muted small">Status</div>
                    <div class="fw-semibold fs-5 text-success">
                        <i class="bi bi-person-check-fill me-1"></i>
                        Selesai Diambil - Barang telah diambil oleh pelanggan
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
