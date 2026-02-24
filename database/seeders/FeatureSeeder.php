<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'name' => 'User',
                'code' => 'user',
                'description' => 'User Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Group',
                'code' => 'role',
                'description' => 'Group Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hak Akses',
                'code' => 'permission',
                'description' => 'Hak Akses Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Akses Group',
                'code' => 'role-assign',
                'description' => 'Akses Group Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Setting',
                'code' => 'setting',
                'description' => 'Setting Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lokasi',
                'code' => 'location',
                'description' => 'Lokasi Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kategori',
                'code' => 'category',
                'description' => 'Kategori Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Satuan',
                'code' => 'unit',
                'description' => 'Satuan Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Produk',
                'code' => 'product',
                'description' => 'Produk Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pelanggan',
                'code' => 'customer',
                'description' => 'Pelanggan Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pemasok',
                'code' => 'supplier',
                'description' => 'Pemasok Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kasir',
                'code' => 'cashier',
                'description' => 'Transaksi Kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penjualan',
                'code' => 'sale',
                'description' => 'Transaksi Penjualan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pembelian',
                'code' => 'purchasing',
                'description' => 'Transaksi Pembelian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pengembalian',
                'code' => 'retur',
                'description' => 'Transaksi Pengembalian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adjustment',
                'code' => 'adjust',
                'description' => 'Transaksi Adjustment',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laporan Penjualan',
                'code' => 'report-transaction',
                'description' => 'Laporan Penjualan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laporan Keuntungan',
                'code' => 'report-laba',
                'description' => 'Laporan Keuntungan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        Feature::insert($features);

        $actions = ['create', 'update', 'delete', 'view'];
        $permissions = [];
        foreach ($features as $key => $feature) {
            foreach ($actions as $action) {
                $permissions[] = [
                    'name' => "{$feature['code']}.{$action}",
                    'feature_id' => $key + 1,
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        Permission::insert($permissions);

        $all_permission = Permission::all();
        Role::where('name', 'dev')->first()->syncPermissions($all_permission);
    }
}
