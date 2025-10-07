@extends('layouts.app')

@section('pageTitle', 'Detail Order')

@push('styles')
<link href="{{ asset('css/show.css') }}" rel="stylesheet">
@endpush

@section('content')

<div class="card-wrapper">
    <div class="card customer-show-page">

        <div class="card">
            <div class="title-header text-center">
                Detail Order
            </div>

            <div class="card-body">
                <h5 class="section-title">Ringkasan</h5>

                <div class="summary-row">
                    <span class="label">Nama Pelanggan</span>
                    <span class="value">{{ $customer->name }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Alamat</span>
                    <span class="value">{{ $customer->address ?? '-' }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Tanggal Masuk</span>
                    <span class="value">{{ \Carbon\Carbon::parse($customer->entry_date)->translatedFormat('d M Y') }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">No Handphone</span>
                    <span class="value">{{ $customer->phone_number ?? '-' }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Jenis Layanan</span>
                    <span class="value">{{ $customer->service_type }}</span>
                </div>
                @if (!empty($customer->laundry_items))
                    <div class="summary-row">
                        <span class="label">Item Laundry</span>
                        <div class="value">
                                @foreach ($customer->laundry_items as $item => $qty)
                                    @if ($qty > 0)
                                    <ul class="laundry-list">
                                            {{ ucwords($item) }}: 
                                            {{ $item === 'pakaian' ? $qty . ' Kg' : $qty . ' pcs' }}
                                        </ul>
                                    @endif
                                @endforeach
                        </div>
                    </div>
                @endif

                @php
                    if ($customer->service_type === 'Regular') {
                        $hargaPerKg = 6000;
                    } elseif ($customer->service_type === 'Express') {
                        $hargaPerKg = 8000;
                    } elseif ($customer->service_type === 'Kilat') {
                        $hargaPerKg = 10000;
                    } else {
                        $hargaPerKg = 0;
                    }

                    $hargaSebelumPickup = $customer->weight * $hargaPerKg;
                @endphp

                @php
                $itemRates = [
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

                <div class="summary-row">
                    <span class="label">Harga</span>
                    <span class="value">
                        @foreach ($customer->laundry_items as $item => $qty)
                            @if ($qty > 0)
                                <div>
                                    {{ ucwords($item) }}: 
                                    @if ($item === 'pakaian')
                                        {{ $qty }} kg x Rp. {{ number_format($hargaPerKg, 0, ',', '.') }} = Rp. 
                                        {{ number_format($hargaPerKg * $qty, 0, ',', '.') }}
                                    @else
                                        {{ $qty }} pcs x Rp. {{ number_format($itemRates[$item], 0, ',', '.') }} = Rp. 
                                        {{ number_format($itemRates[$item] * $qty, 0, ',', '.') }}
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </span>
                </div>

                <div class="summary-row">
                    <span class="label">Total Harga</span>
                    <span class="value">Rp. {{ number_format($customer->total_price, 0, ',', '.') }}</span>
                </div>

                @if ($customer->pickup)
                    <div class="summary-row">
                        <span class="label">Biaya Antar Jemput</span>
                        <span class="value">Rp. 2.000</span>
                    </div>
                @endif
                
                <div class="summary-row">
                    <span class="label">Nama Kurir</span>
                    <span class="value">{{ $customer->pegawai->nama ?? '-' }}</span>
                </div>                               

                <div class="summary-row">
                    <span class="label">Subtotal</span>
                    <span class="value subtotal">Rp. {{ number_format($customer->total_price, 0, ',', '.') }}</span>
                </div>                

                <div class="summary-row mt-4">
                    <span class="label">Status Pembayaran</span>
                    <span class="value">
                        @if ($customer->payment_status === 'Sudah Dibayar')
                            <span class="badge bg-success">Sudah Dibayar</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Dibayar</span>
                        @endif
                    </span>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2 mt-3">
                    @if($customer->payment_status !== 'Sudah Dibayar')
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalBayar">
                            Tandai Sudah Dibayar
                        </button>
                    @endif

                    <button class="btn btn-outline-primary d-flex align-items-center gap-2" onclick="openNota()">
                        <i class="bi bi-printer"></i>
                        Cetak Nota
                    </button>
                </div>
                

                <!-- Modal Nota -->
                <div id="notaModal" class="modal-nota">
                    <div class="nota-content shadow rounded-4 p-4 bg-white">
                        <div class="text-center mb-3">
                            <img src="{{ asset('img/londreey-logo.png') }}" alt="Logo" class="nota-logo mb-2" style="width: 80px;">
                            <h4 class="fw-bold mb-1">LONDREEY</h4>
                            <small class="text-muted">Nota Transaksi</small>
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <div><strong>Nama:</strong> {{ $customer->name }}</div>
                            <div><strong>No Transaksi:</strong> A{{ $customer->id }}</div>
                            <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($customer->entry_date)->translatedFormat('d M Y') }}</div>
                        </div>

                        <h6 class="nota-section-title mt-4">Detail Layanan</h6>

                        @php
                            $itemRates = [
                                'sepatu' => 10000,
                                'boneka kecil' => 10000,
                                'boneka besar' => 20000,
                                'tas' => 10000,
                                'selimut kecil' => 10000,
                                'selimut besar' => 20000,
                                'sprei kecil' => 5000,
                                'sprei besar' => 10000,
                            ];
                        
                            $serviceRates = [
                                'Regular' => 6000,
                                'Express' => 8000,
                                'Kilat' => 10000,
                            ];
                        
                            $hargaPerKg = $serviceRates[$customer->service_type] ?? 0;
                        @endphp
                        
                        {{-- Jenis layanan --}}
                        <div class="transaksi-row mb-2">
                            <div class="transaksi-label">Jenis Layanan</div>
                            <div class="transaksi-value">
                                <div class="text-muted small mb-3">
                                    {{ $customer->service_type }} (Rp. {{ number_format($hargaPerKg, 0, ',', '.') }} / kg)
                                </div>
                            </div>
                        </div>
                        
                        {{-- Rincian Harga --}}
                        <div class="transaksi-row">
                            <div class="transaksi-label">Rincian Harga</div>
                            <div class="transaksi-value">
                                @foreach ($customer->laundry_items as $item => $qty)
                                    @if ($qty > 0)
                                        <div class="text-muted small mb-3">
                                            {{ ucwords($item) }}: 
                                            @if ($item === 'pakaian')
                                                {{ $qty }} kg x Rp. {{ number_format($hargaPerKg, 0, ',', '.') }} = Rp. 
                                                {{ number_format($hargaPerKg * $qty, 0, ',', '.') }}
                                            @else
                                                {{ $qty }} pcs x Rp. {{ number_format($itemRates[$item], 0, ',', '.') }} = Rp. 
                                                {{ number_format($itemRates[$item] * $qty, 0, ',', '.') }}
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        @if($customer->pickup)
                            <div class="transaksi-row">
                                <div class="transaksi-label">Layanan Antar Jemput</div>
                                <span>{{ $customer->pickup ? 'Ya (Biaya Rp. 2.000)' : 'Tidak' }}</span>
                            </div>
                        @endif

                        @if ($customer->pegawai)
                            <div><strong>Kurir:</strong> {{ $customer->pegawai->nama }}</div>
                        @endif
                        
                        <div class="d-flex justify-content-between border-top pt-2 mt-2">
                            <strong class="fs-5">Sub Total</strong>
                            <strong class="fs-5">
                                Rp. {{ number_format($customer->total_price, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="text-end mt-4 d-flex justify-content-end gap-2">
                            <button onclick="closeNota()" class="btn btn-outline-secondary">Kembali</button>
                        
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Bagikan
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="window.print()">Cetak</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="shareToWhatsApp()">Bagikan ke WhatsApp</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
        <script>
            function openNota() {
                document.getElementById('notaModal').classList.add('active');
            }

            function closeNota() {
                document.getElementById('notaModal').classList.remove('active');
            }

            function shareToWhatsApp() {
                const customerName = "{{ $customer->name }}";
                const transactionId = "A{{ $customer->id }}";
                const entryDate = "{{ \Carbon\Carbon::parse($customer->entry_date)->translatedFormat('d M Y') }}";
                const serviceType = "{{ $customer->service_type }}";
                const hargaPerKg = {{ $hargaPerKg }};
                const pickup = {{ $customer->pickup ? 'true' : 'false' }};
                const kurir = "{{ $customer->pegawai->nama ?? '-' }}";
                const total = "{{ number_format($customer->total_price, 0, ',', '.') }}";

                let message = `🧺 *LONDREEY - Nota Laundry*\n\n`;
                message += `*Nama:* ${customerName}\n`;
                message += `*No Transaksi:* ${transactionId}\n`;
                message += `*Tanggal:* ${entryDate}\n\n`;

                message += `🧾 *Detail Layanan*\n`;
                message += `Jenis Layanan: ${serviceType} (Rp ${hargaPerKg.toLocaleString('id-ID')} / kg)\n\n`;

                message += `📌 *Rincian Harga:*\n`;

                @foreach ($customer->laundry_items as $item => $qty)
                    @if ($qty > 0)
                        @if ($item === 'pakaian')
                            message += "- {{ ucwords($item) }}: {{ $qty }} kg x Rp {{ number_format($hargaPerKg, 0, ',', '.') }} = Rp {{ number_format($hargaPerKg * $qty, 0, ',', '.') }}\n";
                        @else
                            message += "- {{ ucwords($item) }}: {{ $qty }} pcs x Rp {{ number_format($itemRates[$item], 0, ',', '.') }} = Rp {{ number_format($itemRates[$item] * $qty, 0, ',', '.') }}\n";
                        @endif
                    @endif
                @endforeach

                if (pickup) {
                    message += "\n🚚 Layanan Antar Jemput: Ya (Biaya Rp 2.000)\n";
                }

                message += `Kurir: ${kurir}\n\n`;
                message += `💰 *Total Bayar:* Rp ${total}\n`;
                message += `\nTerima kasih telah menggunakan layanan *LONDREEY*!`;

                const url = `https://wa.me/?text=${encodeURIComponent(message)}`;
                window.open(url, '_blank');
            }
        </script>

                <!-- Modal Bayar -->
                <div class="modal fade" id="modalBayar" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('customer.bayar', $customer->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                        <h5 class="modal-title">Pembayaran</h5>
                        </div>
                        <div class="modal-body">
                        <p><strong>Nota:</strong> #{{ $customer->id }}</p>
                        <p><strong>Total:</strong> Rp {{ number_format($customer->total_price, 0, ',', '.') }}</p>

                        <div class="form-group">
                            <label for="payment_method">Metode Pembayaran</label>
                            <select class="form-control" name="payment_method" required>
                            <option value="">Pilih</option>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                        </div>
                        <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Bayar</button>
                        </div>
                    </div>
                    </form>
                </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('customers.proses') }}" class="btn btn-process">Lanjut Proses</a>
        </div>

    </div>
</div>
@endsection
