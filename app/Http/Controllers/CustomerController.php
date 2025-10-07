<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sorting berdasarkan tanggal masuk
        $sortOrder = $request->get('sort', 'desc'); // default: terbaru
        $query->orderBy('entry_date', $sortOrder);

        $customers = $query->get(); // Bisa diganti paginate()
        $pegawai = Pegawai::all(); // <- Tambahkan ini

        return view('customers.index', compact('customers', 'pegawai'));
    }

    public function create()
    {
        $pegawai = Pegawai::all();
        return view('customers.create', compact('pegawai'));
    }

    public function store(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'entry_date' => 'required|date',
                'service_type' => 'required|in:Regular,Express,Kilat',
                'phone_number' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'pickup' => 'nullable|boolean',
                'pegawai_id' => 'nullable|exists:pegawai,id',
                'laundry_items' => 'nullable|array',
                'weight' => [
                    'nullable',
                    'numeric',
                    'min:0.1',
                    function ($attribute, $value, $fail) use ($request) {
                        if (!empty($request->laundry_items['pakaian']) && empty($value)) {
                            $fail('Berat wajib diisi jika memilih pakaian.');
                        }
                    }
                ],
            ]);

            if ($request->has('pickup') && !$request->filled('pegawai_id')) {
                return back()->withErrors(['pegawai_id' => 'Pegawai pengantar wajib dipilih jika antar jemput diaktifkan.'])->withInput();
            }

            $serviceRates = [
                'Regular' => 6000,
                'Express' => 8000,
                'Kilat' => 10000,
            ];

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

            $totalPrice = 0;
            $totalItem = 0;
            $laundryItems = [];

            $weight = $request->weight;
            $serviceType = $request->service_type;
            $ratePerKg = $serviceRates[$serviceType];
            $isPickup = $request->has('pickup');

            $laundryInputs = $request->laundry_items ?? [];

            session()->put('hargaPerKg', $ratePerKg);
            
            // Hitung pakaian (berat * tarif layanan)
            if (isset($laundryInputs['pakaian']) && $weight > 0) {
                $totalPrice += $weight * $ratePerKg;
                $totalItem += $weight;
                $laundryItems['pakaian'] = $weight;
            }

            // Hitung item lainnya (jumlah * harga item + tarif layanan)
            foreach ($laundryInputs as $item => $qty) {
                $item = strtolower(trim($item));
                $qty = (int) $qty;
            
                if ($item !== 'pakaian' && isset($itemRates[$item]) && $qty > 0) {
                    $totalPrice += $itemRates[$item] * $qty; // Tanpa tambah service fee
                    $totalItem += $qty;
                    $laundryItems[$item] = $qty;
                }
            }
            

            // Biaya antar jemput (hanya satu kali)
            if ($isPickup) {
                $totalPrice += 2000;
            }

            // Diskon express jika pelanggan sudah 3 kali pakai layanan express
            $isDiscounted = false;
            if ($serviceType === 'Express') {
                $expressCount = Customer::where('name', $request->name)
                    ->where('service_type', 'Express')
                    ->count();

                if ($expressCount >= 3) {
                    $totalPrice *= 0.7;
                    $isDiscounted = true;
                }
            }

            Customer::create([
                'name' => $request->name,
                'entry_date' => $request->entry_date,
                'weight' => $weight,
                'service_type' => $serviceType,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'pickup' => $isPickup,
                'pegawai_id' => $request->pegawai_id,
                'total_price' => $totalPrice,
                'discount_applied' => $isDiscounted,
                'status' => 'Diproses',
                'laundry_items' => $laundryItems,
            ]);


            return redirect()->route('customers.index')->with('success', 'Data berhasil ditambahkan!');
        }



    public function show(Customer $customer)
    {
        $customer->load('pegawai');
        return view('customers.show', compact('customer'));
    }
    
    public function edit(Customer $customer)
    {
        $pegawai = Pegawai::all(); // Ensure you have the pegawai data
        return view('customers.edit', compact('customer', 'pegawai'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'service_type' => 'required|string',
            'entry_date' => 'required|date',
            'weight' => 'required|numeric',
            'status' => 'required|string',
            'pickup' => 'required|in:0,1',
            'notes' => 'nullable|string',
        ]);
        
        $pickup = (bool) $validated['pickup']; // pastikan boolean
        
        // Hitung harga
        $pricePerKg = $validated['service_type'] === 'Express' ? 10000 : 8000;
        $totalPrice = $validated['weight'] * $pricePerKg;
        if ($pickup) {
            $totalPrice += 2000;
        }
        
        $validated['pickup'] = $pickup;
        $validated['total_price'] = $totalPrice;
        
        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }
 
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function proses()
    {
        $customers = Customer::where('status', 'Diproses')
                            ->orderBy('entry_date', 'desc')
                            ->get();

        $pegawai = Pegawai::all(); // <- Tambahkan ini
        return view('customers.proses', compact('customers', 'pegawai'));
    }

    public function markAsSelesai(Customer $customer)
    {
        $customer->update(['status' => 'Selesai']);

        return back()->with('success', 'Status laundry berhasil diperbarui menjadi Selesai.');
    }

    public function selesaiList(Request $request)
    {
        $customers = Customer::where('status', 'selesai')
            ->when($request->search, fn($query) =>
                $query->where('name', 'like', '%' . $request->search . '%')
            )
            ->orderBy('created_at', $request->sort ?? 'desc')
            ->get();

            $pegawai = Pegawai::all();
            return view('customers.selesai', compact('customers', 'pegawai'));
    }

    public function markAntar($id)
    {
        $customer = Customer::findOrFail($id);

        // Opsional: hanya boleh antar jika pilih antar jemput
        if (!$customer->pickup) {
            return back()->with('error', 'Pelanggan ini tidak memilih antar jemput.');
        }

        $customer->status = 'antar';
        $customer->save();

        return redirect()->route('customers.selesaiList')->with('success', 'Laundry siap diantar.');
    }

   

    public function antarList(Request $request)
    {
        $customers = Customer::where('status', 'antar')
            ->when($request->search, fn($query) =>
                $query->where('name', 'like', '%' . $request->search . '%')
            )
            ->orderBy('created_at', $request->sort ?? 'desc')
            ->get();

        return view('customers.antar', compact('customers'));
    }

    public function batalkanProses(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->status = 'Diproses'; // sesuai enum di database
        $customer->save();

        return redirect($request->from ?? route('customers.proses'))
            ->with('success', 'Proses laundry dibatalkan.');
    }

    public function batalkanAntar(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->status = 'Selesai'; // Kembali ke status sebelumnya
        $customer->save();

        return redirect()->route('customers.antarList')->with('success', 'Status antar dibatalkan.');
    }

    public function markSelesaiDiantar($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->status = 'Selesai Diantar';
        $customer->save();

        return redirect()->route('customers.antarList')->with('success', 'Laundry telah diantar dan selesai.');
    }
    
    public function selesaiDiantarList(Request $request)
    {
        $customers = Customer::where('status', 'Selesai Diantar')
            ->when($request->search, fn($query) =>
                $query->where('name', 'like', '%' . $request->search . '%')
            )
            ->orderBy('created_at', $request->sort ?? 'desc')
            ->get();

        return view('customers.selesaiDiantar', compact('customers'));
    }
    public function showSelesai($id)
    {
        $customer = Customer::with('pegawai')->findOrFail($id);
        
        // Optional: Pastikan hanya bisa akses laundry dengan status "selesai diantar"
        if ($customer->status !== 'Selesai Diantar') {
            return redirect()->back()->with('error', 'Laundry ini belum selesai diantar.');
        }

        return view('customers.showselesai', compact('customer'));
    }

    public function markSelesaiDiambil($id)
    {
        $customer = Customer::findOrFail($id);
    
        // Pastikan hanya yang tidak menggunakan antar jemput yang bisa diambil langsung
        if ($customer->pickup) {
            return back()->with('error', 'Laundry ini menggunakan layanan antar jemput.');
        }
    
        $customer->status = 'Selesai Diambil';
        $customer->save();
    
        return redirect()->route('customers.selesaiList')->with('success', 'Laundry telah diambil oleh pelanggan.');
    }
    

    public function selesaiDiambilList(Request $request)
    {
        $customers = Customer::where('status', 'Selesai Diambil')
            ->when($request->search, fn($query) =>
                $query->where('name', 'like', '%' . $request->search . '%')
            )
            ->orderBy('created_at', $request->sort ?? 'desc')
            ->get();

        return view('customers.selesaiDiambil', compact('customers'));
    }

    public function showSelesaiDiambil($id)
    {
        $customer = Customer::findOrFail($id);

        // Validasi: pastikan statusnya memang 'Selesai Diambil'
        if ($customer->status !== 'Selesai Diambil') {
            return redirect()->back()->with('error', 'Data ini belum berstatus Selesai Diambil.');
        }

        return view('customers.showselesaidiambil', compact('customer'));
    }

    public function prioritasList(Request $request)
    {
        $customers = Customer::where('service_type', 'Express')
            ->orderBy('entry_date', $request->get('sort', 'desc'))
            ->get();

        return view('customers.prioritas', compact('customers'));
    }

    public function bayar(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->payment_status = 'Sudah Dibayar';
        $customer->payment_method = $request->payment_method;
        $customer->save();

        return redirect()->back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function gantiPegawai(Request $request, $id)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id',
            'pegawai_lama_id' => 'required|exists:pegawai,id',
            'description' => 'required|string|max:255',
        ]);

        $customer = Customer::findOrFail($id);

        // Simpan alasan ke pegawai lama
        $pegawaiLama = Pegawai::find($request->pegawai_lama_id);
        if ($pegawaiLama) {
            $pegawaiLama->description = $request->description;
            $pegawaiLama->save();
        }

        // Update ke pegawai baru
        $customer->pegawai_id = $request->pegawai_id;
        $customer->save();

        return redirect()->back()->with('success', 'Pegawai berhasil diganti dan alasan dicatat.');
    }



}
