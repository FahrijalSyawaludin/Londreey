@extends('layouts.app')

@stack('scripts')

@section('pageTitle', 'Kelola Laundry - Proses')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <form action="{{ route('customers.proses') }}" method="GET" class="d-flex align-items-center gap-2" style="width: 400px;">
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
                                <span class="badge bg-red-soft">{{ $customer->status }}</span>
                            </td>
                            <td class="text-nowrap align-middle">
                                <div class="d-flex gap-2">
                                    @if ($customer->pickup)
                                        {{-- Tombol: Selesai Diproses --}}
                                        <form id="form-selesai-{{ $customer->id }}" action="{{ route('customers.selesai', $customer->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="confirmSelesai({{ $customer->id }})">Selesai Diproses</button>
                                        </form>
                            
                                        {{-- Tombol: Ganti Pegawai --}}
                                        <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#gantiPegawaiModal-{{ $customer->id }}">
                                            Ganti Pegawai
                                        </button>
                            
                                        {{-- Modal Ganti Pegawai --}}
                                        <div class="modal fade" id="gantiPegawaiModal-{{ $customer->id }}" tabindex="-1" aria-labelledby="gantiPegawaiModalLabel-{{ $customer->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('customers.gantiPegawai', $customer->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="pegawai_lama_id" value="{{ $customer->pegawai_id }}">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="gantiPegawaiModalLabel-{{ $customer->id }}">Ganti Pegawai</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <select name="pegawai_id" class="form-select" required>
                                                                @foreach ($pegawai as $pgw)
                                                                    <option value="{{ $pgw->id }}" {{ $pgw->id == $customer->pegawai_id ? 'selected' : '' }}>
                                                                        {{ $pgw->nama }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="mt-3">
                                                                <label for="description" class="form-label">Alasan Penggantian</label>
                                                                <textarea name="description" class="form-control" rows="3" placeholder="Masukkan alasan penggantian pegawai" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Tombol: Selesai Diproses --}}
                                        <form id="form-selesai-{{ $customer->id }}" action="{{ route('customers.selesai', $customer->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="confirmSelesai({{ $customer->id }})">Selesai Diproses</button>
                                        </form>
                                    @endif
                            
                                    {{-- Tombol: Batalkan --}}
                                    <form id="form-batal-{{ $customer->id }}" action="{{ route('customers.batalkanProses', $customer->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="from" value="{{ url()->current() }}">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmBatal({{ $customer->id }})">Batalkan</button>
                                    </form>
                                </div>
                            </td>                                                                                   
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data laundry.</td>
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
        function confirmSelesai(id) {
            Swal.fire({
                title: 'Tandai sebagai selesai?',
                text: "Laundry akan dipindahkan ke status 'Selesai'.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, tandai selesai',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-selesai-' + id).submit();
                }
            });
        }
        function confirmAntar(id) {
            Swal.fire({
                title: 'Tandai Siap Antar?',
                text: 'Laundry akan dipindahkan ke tahap pengantaran.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, lanjut',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-antar-' + id).submit();
                }
            });
        }

        function confirmDiambil(id) {
            Swal.fire({
                title: 'Tandai Selesai Diambil?',
                text: 'Laundry akan dianggap sudah diambil oleh pelanggan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, tandai selesai',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-diambil-' + id).submit();
                }
            });
        }

        function confirmBatal(id) {
            Swal.fire({
                title: 'Batalkan Proses?',
                text: 'Data akan dikembalikan ke status sebelumnya.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, batalkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-batal-' + id).submit();
                }
            });
        }
    </script>
@endpush