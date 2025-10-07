<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::whereIn('status', ['Selesai Diantar', 'Selesai Diambil'])
            ->when($request->search, fn($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
            )
            ->orderBy('entry_date', 'desc')
            ->get();

        // Hitung subtotal hanya dari data yang tampil dan yang sudah dibayar
        $subtotal = $customers->filter(fn($cust) => $cust->payment_status === 'Sudah Dibayar')->sum('total_price');

        return view('keuangan.index', compact('customers', 'subtotal'));
    }

    public function markPaid($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->payment_status = 'Sudah Dibayar';
        $customer->is_paid = 1; // Tambahkan ini
        $customer->save();

        return redirect()->back()->with('success', 'Status ditandai sebagai sudah dibayar.');
    }

    public function markUnpaid($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->payment_status = 'Belum Dibayar';
        $customer->is_paid = 0; // Tambahkan ini
        $customer->save();

        return redirect()->back()->with('success', 'Status ditandai sebagai belum dibayar.');
    }
    
    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->pickup) {
            return view('keuangan.detailtransaksi', compact('customer'));
        } else {
            return view('keuangan.detailtransaksiNonAntar', compact('customer'));
        }
    }

}
