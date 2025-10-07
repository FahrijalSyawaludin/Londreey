<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Customer::create([
            'name' => 'Budiono',
            'entry_date' => '2025-03-14',
            'service_type' => 'Express',
            'weight' => 2,
            'price' => 20000,
            'status' => 'Diproses'
        ]);
    }
}

