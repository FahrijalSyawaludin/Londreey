@extends('layouts.app')

@stack('scripts')

@section('pageTitle', 'Kelola Laundry - Antar')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <form action="{{ route('customers.antarList') }}" method="GET" class="d-flex align-items-center gap-2" style="width: 400px;">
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
                <a href="{{ route('customers.proses') }}" class="laundry-tab tab-proses {{ request()->routeIs('customers.proses') ? 'active' : '' }}">Proses</a>
                <a href="{{ route('customers.selesaiList') }}" class="laundry-tab tab-selesai {{ request()->routeIs('customers.selesaiList') ? 'active' : '' }}">Selesai</a>
                <a href="{{ route('customers.antarList') }}" class="laundry-tab tab-antar {{ request()->routeIs('customers.antarList') ? 'active' : '' }}">Antar</a>
                <a href="{{ route('customers.selesaiDiantarList') }}" class="laundry-tab tab-selesai-diantar {{ request()->routeIs('customers.selesaiDiantarList') ? 'active' : '' }}">Selesai Diantar</a>
                <a href="{{ route('customers.selesaiDiambilList') }}" class="laundry-tab {{ request()->routeIs('customers.selesaiDiambilList') ? 'active' : '' }}">Selesai Diambil</a>                
            </div>            
        </div>
    </div>

    {{-- Tabel Daftar Laundry --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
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
                            <td>
                                <img src="{{ asset('img/laundry-basket.png') }}" width="50" alt="Icon Laundry">
                            </td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->service_type }}</td>
                            <td>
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
                            <td>{{ \Carbon\Carbon::parse($customer->entry_date)->translatedFormat('d F Y') }}</td>
                            <td>Rp {{ number_format($customer->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-blue-soft">{{ $customer->status }}</span>
                            </td>
                            
                            {{-- Tombol Aksi --}}
                            <td class="text-nowrap align-middle">
                                <div class="d-flex gap-2">
                                    {{-- Tombol Selesai Diantar --}}
                                    <form id="form-selesai-antar-{{ $customer->id }}" action="{{ route('customers.selesaiDiantar', $customer->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="from" value="{{ url()->current() }}">
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="confirmSelesaiAntar({{ $customer->id }})">Selesai Diantar</button>
                                    </form>

                                    {{-- Tombol Batalkan Antar --}}
                                    <form id="form-batal-antar-{{ $customer->id }}" action="{{ route('customers.batalkanAntar', $customer->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="from" value="{{ url()->current() }}">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmBatalAntar({{ $customer->id }})">Batalkan Antar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data laundry.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmSelesaiAntar(id) {
        Swal.fire({
            title: 'Tandai sebagai Selesai Diantar?',
            text: 'Pastikan laundry sudah diterima pelanggan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, selesai',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-selesai-antar-' + id).submit();
            }
        });
    }

    function confirmBatalAntar(id) {
        Swal.fire({
            title: 'Batalkan Antar?',
            text: 'Laundry akan dikembalikan ke status sebelumnya.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, batalkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-batal-antar-' + id).submit();
            }
        });
    }
</script>
@endpush
