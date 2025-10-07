@extends('layouts.app')

@section('pageTitle', 'Detail Transaksi Pelanggan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/detailtransaksi.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="transaksi-card">
        <div class="transaksi-title">Data Transaksi Pelanggan</div>

        <div class="transaksi-row">
            <div class="transaksi-label">No Transaksi</div>
            <div class="transaksi-value">: {{ 'A' . $customer->id }}</div>
        </div>

        <div class="transaksi-row">
            <div class="transaksi-label">Tanggal Masuk</div>
            <div class="transaksi-value">: {{ \Carbon\Carbon::parse($customer->entry_date)->format('d-m-Y') }}</div>
        </div>

        <div class="transaksi-row">
            <div class="transaksi-label">Tanggal Transaksi</div>
            <div class="transaksi-value">: {{ $customer->created_at->format('d-m-Y H:i') }}</div>
        </div>

        <div class="transaksi-row">
            <div class="transaksi-label">Jenis Layanan</div>
            <div class="transaksi-value">: {{ $customer->service_type }}</div>
        </div>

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

        <div class="transaksi-row">
            <div class="transaksi-label">Harga Detail</div>
            <div class="transaksi-value">
                <div>
                    @foreach ($customer->laundry_items as $item => $qty)
                        @if ($qty > 0)
                            <div>:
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
        </div>               

        <div class="transaksi-row">
            <div class="transaksi-label">Layanan Antar Jemput</div>
            <div class="transaksi-value">: {{ $customer->pickup ? 'Ya (Biaya Rp. 2.000)' : 'Tidak' }}</div>
        </div>

        @if ($customer->pegawai)
            <div class="transaksi-row">
                <div class="transaksi-label">Kurir Pengantar</div>
                <div class="transaksi-value">: {{ $customer->pegawai->nama }}</div>
            </div>
        @endif

        <div class="transaksi-row">
            <div class="transaksi-label">Status Pengerjaan</div>
            <div class="transaksi-value text-danger">: {{ $customer->status }}</div>
        </div>

        <div class="transaksi-row">
            <div class="transaksi-label">Status Pembayaran</div>
            <div class="transaksi-value">
                : 
                @if ($customer->is_paid)
                    <span class="badge-lunas">Lunas</span>
                @else
                    <span class="badge-belum">Belum Dibayar</span>
                @endif
            </div>
        </div>

        <div class="transaksi-row fw-bold fs-5">
            <div class="transaksi-label">Subtotal</div>
            <div class="transaksi-value">: Rp. {{ number_format($customer->total_price - ($customer->ongkir ?? 0), 0, ',', '.') }}</div>
        </div>

        <hr>

        <div class="transaksi-row">
            <div class="transaksi-label">Nama Pelanggan</div>
            <div class="transaksi-value">: {{ $customer->name }}</div>
        </div>

        <div class="transaksi-row">
            <div class="transaksi-label">No Handphone</div>
            <div class="transaksi-value">: {{ $customer->phone_number }}</div>
        </div>

        <div class="transaksi-row">
            <div class="transaksi-label">Alamat</div>
            <div class="transaksi-value">: {{ $customer->address }}</div>
        </div>

        <div class="transaksi-buttons mt-4">
            <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary" onclick="openNota()">Cetak Nota</button>

            <!-- Modal Popup -->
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
</div>
@endsection
