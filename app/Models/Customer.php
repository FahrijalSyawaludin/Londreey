<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name', 'address', 'phone_number', 'entry_date',
        'service_type', 'weight', 'total_price', 'status', 'pickup', 'discount_applied', 'payment_status', 'payment_method','pegawai_id', 'laundry_items'
    ];

    public function getPricePerKgAttribute()
    {
        return match ($this->service_type) {
            'Kilat' => 10000,
            'Express' => 10000,
            'Regular' => 8000,
            default => 0,
        };
    }

    // Relasi di model Customer.php
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    protected $casts = [
        'laundry_items' => 'array',
    ];
    

    
}
