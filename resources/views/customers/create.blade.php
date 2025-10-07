@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer-create.css') }}">
@endpush

@section('pageTitle', 'Tambah Data Pelanggan')

@section('content')
<div class="py-10 px-4 sm:px-6 lg:px-8">
    <div class="form-card">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Pelanggan</h2>

        <form action="{{ route('customers.store') }}" method="POST" class="form-section">
            @csrf

            <div class="form-row">
                <div>
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="name" required class="form-input-custom">
                </div>
                <div>
                    <label class="form-label">No. HP</label>
                    <input type="text" name="phone_number" class="form-input-custom">
                </div>
            </div>

            <div>
                <label class="form-label">Alamat</label>
                <input type="text" name="address" class="form-input-custom">
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="entry_date" required class="form-input-custom">
                </div>
            </div>

            <!-- Form Laundry Items -->
            <div class="mb-3">
                <label class="form-label">Pilih Jenis Laundry</label>

                {{-- Pakaian --}}
                <div class="mb-2">
                    <label>
                        <input type="checkbox" id="pakaianCheck" name="laundry_items[pakaian]" value="1" onchange="toggleWeightInput()"> Pakaian
                    </label>
                    <input type="hidden" name="laundry_items[pakaian]" value="0">
                </div>
                <div id="weightInput" style="display: none; margin-left: 20px;">
                    <label class="form-label">Berat (kg) <span style="color:red">*</span></label>
                    <input type="number" name="weight" id="weight" step="0.1" min="0.1" class="form-input-custom">
                </div>

                {{-- Boneka --}}
                <div class="mb-2">
                    <label><input type="checkbox" id="bonekaCheck" onchange="toggleSection('bonekaOptions')"> Boneka</label>
                    <div id="bonekaOptions" style="display: none; margin-left: 20px;">
                        <label><input type="checkbox" onchange="toggleInput('bonekaKecilInput')"> Boneka Kecil</label>
                        <div id="bonekaKecilInput" style="display: none; margin-left: 20px;">
                            <label>Item <span style="color:red">*</span></label>
                            <input type="number" name="laundry_items[boneka kecil]" min="0" class="form-input-custom">
                        </div>

                        <label><input type="checkbox" onchange="toggleInput('bonekaBesarInput')"> Boneka Besar</label>
                        <div id="bonekaBesarInput" style="display: none; margin-left: 20px;">
                            <label>Item <span style="color:red">*</span></label>
                            <input type="number" name="laundry_items[boneka besar]" min="0" class="form-input-custom">
                        </div>
                    </div>
                </div>

                {{-- Selimut --}}
                <div class="mb-2">
                    <label><input type="checkbox" id="selimutCheck" onchange="toggleSection('selimutOptions')"> Selimut</label>
                    <div id="selimutOptions" style="display: none; margin-left: 20px;">
                        <label><input type="checkbox" onchange="toggleInput('selimutKecilInput')"> Selimut Kecil</label>
                        <div id="selimutKecilInput" style="display: none; margin-left: 20px;">
                            <label>Item <span style="color:red">*</span></label>
                            <input type="number" name="laundry_items[selimut kecil]" min="0" class="form-input-custom">
                        </div>

                        <label><input type="checkbox" onchange="toggleInput('selimutBesarInput')"> Selimut Besar</label>
                        <div id="selimutBesarInput" style="display: none; margin-left: 20px;">
                            <label>Item <span style="color:red">*</span></label>
                            <input type="number" name="laundry_items[selimut besar]" min="0" class="form-input-custom">
                        </div>
                    </div>
                </div>

                {{-- Sprei --}}
                <div class="mb-2">
                    <label><input type="checkbox" id="spreiCheck" onchange="toggleSection('spreiOptions')"> Sprei</label>
                    <div id="spreiOptions" style="display: none; margin-left: 20px;">
                        <label><input type="checkbox" onchange="toggleInput('spreiKecilInput')"> Sprei Kecil</label>
                        <div id="spreiKecilInput" style="display: none; margin-left: 20px;">
                            <label>Item <span style="color:red">*</span></label>
                            <input type="number" name="laundry_items[sprei kecil]" min="0" class="form-input-custom">
                        </div>

                        <label><input type="checkbox" onchange="toggleInput('spreiBesarInput')"> Sprei Besar</label>
                        <div id="spreiBesarInput" style="display: none; margin-left: 20px;">
                            <label>Item <span style="color:red">*</span></label>
                            <input type="number" name="laundry_items[sprei besar]" min="0" class="form-input-custom">
                        </div>
                    </div>
                </div>

                {{-- Sepatu --}}
                <div class="mb-2">
                    <label><input type="checkbox" id="sepatuCheck" onchange="toggleInput('sepatuInput')"> Sepatu</label>
                    <div id="sepatuInput" style="display: none; margin-left: 20px;">
                        <label>Jumlah Sepatu <span style="color:red">*</span></label>
                        <input type="number" name="laundry_items[sepatu]" min="0" class="form-input-custom">
                    </div>
                </div>

                {{-- Tas --}}
                <div class="mb-2">
                    <label><input type="checkbox" id="tasCheck" onchange="toggleInput('tasInput')"> Tas</label>
                    <div id="tasInput" style="display: none; margin-left: 20px;">
                        <label>Jumlah Tas <span style="color:red">*</span></label>
                        <input type="number" name="laundry_items[tas]" min="0" class="form-input-custom">
                    </div>
                </div>
            </div>
            
            <div>
                <label class="form-label mb-1">Jenis Layanan</label>
                <div class="flex gap-6">
                    <label class="inline-flex items-center">
                        <input type="radio" name="service_type" value="Regular" class="radio-custom" checked>
                        <span class="ml-2">Regular</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="service_type" value="Express" class="radio-custom">
                        <span class="ml-2">Express</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="service_type" value="Kilat" class="radio-custom">
                        <span class="ml-2">Kilat</span>
                    </label>
                </div>
            </div>
            
            <div>
                <label class="form-label">Antar Jemput</label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="pickup" id="pickup" value="1" class="checkbox-custom">
                    <span class="ml-2">Ya</span>
                </label>
            </div>

            <div id="pegawai-selector" style="display: none;">
                <label class="form-label">Pilih Pegawai Pengantar</label>
                <select name="pegawai_id" class="form-input-custom">
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach ($pegawai as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} - {{ $p->jabatan }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Total Bayar (Rp)</label>
                <input type="number" name="total_price" id="total_price" class="form-input-custom" readonly>
            </div>

            <div class="pt-6 text-right">
                <button type="submit" class="btn-save">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const weightInput = document.getElementById('weight');
    const priceInput = document.getElementById('total_price');
    const serviceRadios = document.querySelectorAll('input[name="service_type"]');
    const pickupCheckbox = document.getElementById('pickup');
    const pegawaiSelector = document.getElementById('pegawai-selector');
    const pegawaiSelect = document.querySelector('select[name="pegawai_id"]');
    const nameInput = document.querySelector('input[name="name"]');

    function calculateTotal() {
        const weight = parseFloat(weightInput.value) || 0;
        const serviceType = document.querySelector('input[name="service_type"]:checked').value;
        const pickup = pickupCheckbox.checked;

        let pricePerKg = 0;
        if (serviceType === 'Regular') {
            pricePerKg = 6000;
        } else if (serviceType === 'Express') {
            pricePerKg = 8000;
        } else if (serviceType === 'Kilat') {
            pricePerKg = 10000;
        }

        let total = 0;

        // Hitung harga berdasarkan berat pakaian
        const pakaianChecked = document.getElementById('pakaianCheck')?.checked;
        if (pakaianChecked && weight > 0) {
            total += weight * pricePerKg;
        }

        // Harga per item
        const itemRates = {
            'boneka kecil': 10000,
            'boneka besar': 20000,
            'selimut kecil': 10000,
            'selimut besar': 20000,
            'sprei kecil': 5000,
            'sprei besar': 10000,
            'sepatu': 10000,
            'tas': 10000
        };

        // Loop input item dan tambahkan ke total
        for (const item in itemRates) {
            const selector = `input[name="laundry_items[${item}]"]`;
            const input = document.querySelector(selector);
            if (input && input.closest('div').style.display !== 'none') {
                const qty = parseInt(input.value) || 0;
                if (qty > 0) {
                    total += qty * itemRates[item];
                }
            }
        }

        // Tambah biaya antar jemput
        if (pickup) {
            total += 2000;
        }

        priceInput.value = total;
    }

    function togglePegawaiSelector() {
        const show = pickupCheckbox.checked;
        pegawaiSelector.style.display = show ? 'block' : 'none';

        if (show) {
            pegawaiSelect.setAttribute('required', 'required');
        } else {
            pegawaiSelect.removeAttribute('required');
        }
    }

    function validateForm() {
        const nameValue = nameInput.value.trim();
        const isPickupChecked = pickupCheckbox.checked;
        const selectedPegawai = pegawaiSelect.value;

        if (!nameValue) {
            Swal.fire({
                title: 'Peringatan!',
                text: 'Harap isi nama pelanggan terlebih dahulu.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return false;
        }

        if (isPickupChecked && !selectedPegawai) {
            Swal.fire({
                title: 'Peringatan!',
                text: 'Harap pilih pegawai pengantar sebelum melanjutkan.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return false;
        }

        return true;
    }

    // Add event listeners after DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        calculateTotal();
        togglePegawaiSelector();

        weightInput.addEventListener('input', calculateTotal);
        serviceRadios.forEach(radio => radio.addEventListener('change', calculateTotal));
        pickupCheckbox.addEventListener('change', () => {
            calculateTotal();
            togglePegawaiSelector();
        });

        // ⬇ Tambahkan ini agar semua input item juga dihitung saat diketik
    document.querySelectorAll('input.form-input-custom').forEach(input => {
        input.addEventListener('input', calculateTotal);
    });

       // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function (e) {
            if (!validateForm()) {
                e.preventDefault(); // Prevent form from being submitted if validation fails
            }
        });
    });

    function toggleWeightInput() {
        const check = document.getElementById('pakaianCheck');
        const weightInput = document.getElementById('weightInput');
        weightInput.style.display = check.checked ? 'block' : 'none';
    }

    function toggleSection(sectionId) {
        const section = document.getElementById(sectionId);
        section.style.display = section.style.display === 'none' ? 'block' : 'none';
    }

    function toggleInput(inputId) {
        const input = document.getElementById(inputId);
        input.style.display = input.style.display === 'none' ? 'block' : 'none';
    }
</script>
@endpush
@endsection
