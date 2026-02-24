<?php

namespace Database\Seeders;

use App\Models\SysConfig;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SysConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'code' => 'store_name',
                'value' => 'PT Berkah Jaya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'store_address',
                'value' => 'Jl. Anggrek Putih No. 23 Kec. Lowokwaru Kota Malang, Jawa Timur 65141 Indonesia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'store_phone',
                'value' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'payment',
                'value' => 'cash',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'midtrans',
                'value' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'midtrans_server_key',
                'value' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'midtrans_client_key',
                'value' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'midtrans_production',
                'value' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'xendit',
                'value' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'xendit_secret_key',
                'value' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'xendit_public_key',
                'value' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'xendit_production',
                'value' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        foreach ($data as $row) {
            SysConfig::create($row);
        }
    }
}
