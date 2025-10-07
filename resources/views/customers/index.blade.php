@extends('layouts.app')

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('pageTitle', 'Data Pelanggan')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>

            <form action="{{ route('customers.index') }}" method="GET" class="d-flex align-items-center gap-2" style="width: 400px;">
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

        @if($customers->isEmpty())
            <div class="alert alert-warning">Belum ada data pelanggan.</div>
        @else
            @foreach($customers as $customer)
                <div class="card mb-4 shadow-sm">
                    <div class="card-body d-flex align-items-start">
                        @php
                            $itemIcons = [
                                'pakaian' => 'baju.png',
                                'sepatu' => 'sepatu.png',
                                'boneka kecil' => 'boneka.png',
                                'boneka besar' => 'boneka.png',
                                'tas' => 'tas.png',
                                'selimut kecil' => 'selimut.png',
                                'selimut besar' => 'selimut.png',
                                'sprei kecil' => 'sprei.png',
                                'sprei besar' => 'sprei.png',
                            ];
            
                            $icon = 'laundry-basket.png'; // default
                            foreach ($customer->laundry_items as $item => $qty) {
                                if ($qty > 0 && isset($itemIcons[$item])) {
                                    $icon = $itemIcons[$item];
                                    break;
                                }   
                            }
                        @endphp
            
                        <div class="me-3">
                            <img src="{{ asset('img/' . $icon) }}" alt="Item Icon" style="width: 80px; height: 200px; object-fit: contain;">
                        </div>
            
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title text-success fw-bold">{{ $customer->service_type }}</h5>
                                <h5 class="text-success">Rp. {{ number_format($customer->total_price, 0, ',', '.') }}</h5>
                            </div>
                            <p class="mb-1">Nama Pelanggan: <strong>{{ $customer->name }}</strong></p>
                            <p class="mb-1">Tanggal Masuk: {{ \Carbon\Carbon::parse($customer->entry_date)->format('d M Y') }}</p>
            
                            @if (!empty($customer->laundry_items))
                                <p class="mb-1 fw-bold">Item Laundry:</p>
                                <ul class="mb-2 ps-3">
                                    @foreach ($customer->laundry_items as $item => $quantity)
                                        @if ($quantity > 0)
                                            <li>
                                                {{ ucwords(str_replace('_', ' ', $item)) }}:
                                                {{ $quantity }} {{ $item === 'pakaian' ? 'Kg' : 'pcs' }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif

                            <div class="d-flex align-items-center gap-3 mb-2">
                                @php
                                    $statusUrutan = [
                                        'Diproses' => ['icon' => 'bi-gear', 'class' => 'fw-bold text-red-soft'],
                                        'Selesai' => ['icon' => 'bi-check2-circle', 'class' => 'fw-semibold text-yellow-soft'],
                                        'Antar' => ['icon' => 'bi-truck', 'class' => 'fw-semibold text-blue-soft'],
                                        'Selesai Diantar' => ['icon' => 'bi-check-circle-fill', 'class' => 'fw-semibold text-success'],
                                        'Selesai Diambil' => ['icon' => 'bi-person-check-fill', 'class' => 'fw-semibold text-success'],
                                    ];
                            
                                    $statusAktif = $customer->status;
                                @endphp
                            
                                @foreach ($statusUrutan as $status => $info)
                                    @php
                                        $isAktif = false;
                            
                                        // Tentukan urutan aktif berdasarkan pickup atau tidak
                                        if ($customer->pickup) {
                                            $alurPickup = ['Diproses', 'Selesai', 'Antar', 'Selesai Diantar'];
                                            $isAktif = in_array($status, $alurPickup) && array_search($status, $alurPickup) <= array_search($statusAktif, $alurPickup);
                                        } else {
                                            $alurAmbilSendiri = ['Diproses', 'Selesai', 'Selesai Diambil'];
                                            $isAktif = in_array($status, $alurAmbilSendiri) && array_search($status, $alurAmbilSendiri) <= array_search($statusAktif, $alurAmbilSendiri);
                                        }
                                    @endphp
                            
                                    @if(($customer->pickup && in_array($status, ['Diproses', 'Selesai', 'Antar', 'Selesai Diantar'])) || 
                                        (!$customer->pickup && in_array($status, ['Diproses', 'Selesai', 'Selesai Diambil'])))
                                        <div class="{{ $isAktif ? $info['class'] : 'text-muted' }}">
                                            <i class="bi {{ $info['icon'] }}"></i> {{ $status }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>                                                  

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-outline-secondary btn-sm">Lihat Detail</a>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('customers.edit', $customer->id) }}" class="text-primary"><i class="bi bi-pencil-square fs-5"></i></a>
                                    <form id="delete-form-{{ $customer->id }}" action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $customer->id }})" class="btn btn-link p-0 text-danger">
                                            <i class="bi bi-trash fs-5"></i>
                                        </button>
                                    </form>                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data pelanggan akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
