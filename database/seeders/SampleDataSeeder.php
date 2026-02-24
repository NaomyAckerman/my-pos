<?php

namespace Database\Seeders;

use App\Enums\StockMovementReferenceType;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // * SEED UNIT ------------------------------------------------------------------------
        $this->seedUnits();

        // * SEED LOCATION ------------------------------------------------------------------------
        $this->seedLocations();

        // * DATA CATEGORY ------------------------------------------------------------------------
        $this->seedCategories();

        // * SEED CUSTOMER ------------------------------------------------------------------------
        $this->seedCustomers();

        // * SEED SUPPLIER ------------------------------------------------------------------------
        $this->seedSuppliers();

        // * SEED PRODUCT ------------------------------------------------------------------------
        $this->seedProducts();
    }

    private function seedLocations()
    {
        $locations = collect([
            [
                'name' => 'Rak A1',
                'description' => 'Rak depan kiri untuk snack dan produk promo',
                'is_active' => true,
            ],
            [
                'name' => 'Rak A2',
                'description' => 'Rak depan tengah untuk makanan ringan dan biskuit',
                'is_active' => true,
            ],
            [
                'name' => 'Rak A3',
                'description' => 'Rak depan kanan untuk minuman dan produk botol',
                'is_active' => true,
            ],

            [
                'name' => 'Rak B1',
                'description' => 'Rak tengah kiri untuk kebutuhan rumah tangga',
                'is_active' => true,
            ],
            [
                'name' => 'Rak B2',
                'description' => 'Rak tengah untuk produk perawatan diri',
                'is_active' => true,
            ],
            [
                'name' => 'Rak B3',
                'description' => 'Rak tengah kanan untuk alat tulis dan aksesoris',
                'is_active' => true,
            ],

            [
                'name' => 'Rak C1',
                'description' => 'Rak belakang kiri untuk stok makanan',
                'is_active' => true,
            ],
            [
                'name' => 'Rak C2',
                'description' => 'Rak belakang tengah untuk minuman kemasan besar',
                'is_active' => true,
            ],
            [
                'name' => 'Rak C3',
                'description' => 'Rak belakang kanan untuk produk bulk dan refill',
                'is_active' => true,
            ],

            [
                'name' => 'Rak Promo',
                'description' => 'Rak khusus produk promo dan diskon',
                'is_active' => true,
            ],
            [
                'name' => 'Rak Kasir',
                'description' => 'Rak di dekat kasir untuk produk impulse buying',
                'is_active' => true,
            ],
        ]);

        return $locations
            ->map(fn($location) => Location::create($location))
            ->keyBy('name');
    }

    private function seedCategories()
    {
        $categories = collect([
            [
                'name' => 'Minuman',
                'description' => 'Aneka minuman segar dan kemasan',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Makanan Ringan',
                'description' => 'Camilan dan snack kemasan',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1621939514649-280e2ee25f60?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Makanan Berat',
                'description' => 'Makanan siap saji dan frozen food',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Produk Susu',
                'description' => 'Susu, yogurt, dan produk olahan susu',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Roti & Kue',
                'description' => 'Roti segar dan aneka kue',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Bumbu & Rempah',
                'description' => 'Bumbu masak dan rempah-rempah',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Perawatan Tubuh',
                'description' => 'Sabun, shampoo, dan perawatan diri',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Kebutuhan Rumah',
                'description' => 'Perlengkapan rumah tangga',
                'is_active' => true,
                'image_url' => 'https://images.unsplash.com/photo-1583947215259-38e31be8751f?w=400&h=400&fit=crop',
            ],
        ]);

        $categories->map(function ($category) {
            $slug = Str::slug($category['name']);
            $image_path = $this->downloadImage(
                $category['image_url'],
                'category',
                'cat-' . $slug
            );

            return Category::create([
                'name' => $category['name'],
                'description' => $category['description'],
                'is_active' => $category['is_active'],
                'image' => $image_path,
            ]);
        })->keyBy('name');
    }

    private function seedCustomers()
    {
        $customers = collect([
            ['name' => 'Andi Nugraha', 'phone' => '6281211111111', 'address' => 'Jl. Melati No. 21, Bandung', 'is_active' => true],
            ['name' => 'Bunga Maharani', 'phone' => '6281312345678', 'address' => 'Jl. Mawar No. 5, Jakarta', 'is_active' => true],
            ['name' => 'Cici Amelia', 'phone' => '6281512340000', 'address' => 'Jl. Anggrek No. 17, Surabaya', 'is_active' => true],
            ['name' => 'Davin Pradipta', 'phone' => '6285612349911', 'address' => 'Jl. Kenanga No. 2, Yogyakarta', 'is_active' => true],
            ['name' => 'Eko Saputra', 'phone' => '6287712348822', 'address' => 'Jl. Cemara No. 45, Semarang', 'is_active' => true],
            ['name' => 'Fitri Lestari', 'phone' => '6282213345566', 'address' => 'Jl. Sakura No. 7, Medan', 'is_active' => true],
            ['name' => 'Gina Putri', 'phone' => '6281399887766', 'address' => 'Jl. Dahlia No. 12, Malang', 'is_active' => true],
            ['name' => 'Hendra Wijaya', 'phone' => '6285544332211', 'address' => 'Jl. Flamboyan No. 8, Denpasar', 'is_active' => true],
        ]);

        return $customers
            ->map(fn($customer) => Customer::create($customer))
            ->keyBy('name');
    }

    private function seedUnits()
    {
        $units = collect([
            [
                'name' => 'Pieces',
                'symbol' => 'pcs',
            ],
            [
                'name' => 'Gram',
                'symbol' => 'g',
            ],
            [
                'name' => 'Kilogram',
                'symbol' => 'kg',
            ],
            [
                'name' => 'Milliliter',
                'symbol' => 'ml',
            ],
            [
                'name' => 'Liter',
                'symbol' => 'l',
            ],
            [
                'name' => 'Pack',
                'symbol' => 'pack',
            ],
            [
                'name' => 'Box',
                'symbol' => 'box',
            ],
            [
                'name' => 'Carton',
                'symbol' => 'ctn',
            ],
        ]);

        return $units
            ->map(fn($unit) => Unit::create($unit))
            ->keyBy('name');
    }

    private function seedSuppliers()
    {
        $suppliers = collect([
            [
                'name' => 'PT Sumber Makmur Sejahtera',
                'phone' => '081234567801',
                'email' => 'sales@sumbermakmur.co.id',
                'address' => 'Jl. Raya Industri No. 12, Jakarta',
                'is_active' => true,
            ],
            [
                'name' => 'CV Maju Jaya Abadi',
                'phone' => '081234567802',
                'email' => 'order@majujaya.co.id',
                'address' => 'Jl. Gatot Subroto No. 88, Bandung',
                'is_active' => true,
            ],
            [
                'name' => 'PT Berkah Niaga Sentosa',
                'phone' => '081234567803',
                'email' => 'cs@berkahniaga.id',
                'address' => 'Jl. Ahmad Yani No. 25, Surabaya',
                'is_active' => true,
            ],
            [
                'name' => 'CV Mitra Distribusi',
                'phone' => '081234567804',
                'email' => 'mitra@distribusi.co.id',
                'address' => 'Jl. Diponegoro No. 15, Semarang',
                'is_active' => true,
            ],
            [
                'name' => 'PT Global Retail Supply',
                'phone' => '081234567805',
                'email' => 'sales@globalretail.id',
                'address' => 'Jl. Sudirman No. 100, Jakarta',
                'is_active' => true,
            ],
            [
                'name' => 'UD Sejahtera Bersama',
                'phone' => '081234567806',
                'email' => 'udsejahtera@gmail.com',
                'address' => 'Jl. Merdeka No. 7, Yogyakarta',
                'is_active' => true,
            ],
        ]);

        return $suppliers
            ->map(fn($supplier) => Supplier::create($supplier))
            ->keyBy('name');
    }

    private function seedProducts()
    {
        $products = collect([
            [
                "name" => "Shampoo Pantene 170ml (BL)",
                "category_id" => 8,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Shampoo Pantene 170ml (BL)",
                "cost_price" => 22000,
                "sell_price" => 32000,
                "is_active" => true,
                "image_url" => "https://images.ctfassets.net/z3lnpkvuhwcm/16fucNUANzPOiOyaQIheY6/5018f143571f5571c0bcb82755e0bcfc/04902430414937_C1N1.jpg?fm=webp",
                "stock" => 100,
                "units" => [
                    ["unit" => 8, "multiplier" => 24, 'sell_price' => 600000]
                ]
            ],
            [
                "name" => "Sedaap mie instant goreng korean spicy 87g",
                "category_id" => 3,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Sedaap mie instant goreng korean spicy 87g",
                "cost_price" => 2500,
                "sell_price" => 3000,
                "is_active" => true,
                "image_url" => "https://cdn-klik.klikindomaret.com/klik-catalog/product/20096781_1.jpg",
                "stock" => 200,
                "units" => [
                    ["unit" => 8, "multiplier" => 40, 'sell_price' => 108000]
                ]
            ],
            [
                "name" => "Nestle Bear Brand Susu Beruang 189ml",
                "category_id" => 1,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Bear brand terbuat dari 100% susu sapi steril murni. Susu steril dianjurkan untuk setiap kegunaan yang membutuhkan susu dan dapat di konsumsi setiap hari sesuai kebutuhan.",
                "cost_price" => 10000,
                "sell_price" => 11000,
                "is_active" => true,
                "image_url" => "https://cdn-klik.klikindomaret.com/klik-catalog/product/10004906_1.jpg",
                "stock" => 50,
                "units" => []
            ],
            [
                "name" => "Pucuk Harum Minuman Teh Less Sugar 350ml",
                "category_id" => 1,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Minuman teh yang dibuat dari daun teh pilihan yang berkualitas dengan gula yang lebih sedikit.",
                "cost_price" => 2500,
                "sell_price" => 3800,
                "is_active" => true,
                "image_url" => "https://cdn-klik.klikindomaret.com/klik-catalog/product/20048155_1.jpg",
                "stock" => 50,
                "units" => []
            ],
            [
                "name" => "Sosro Fruit Tea Blackcurrant 350ml",
                "category_id" => 1,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Minuman teh rasa blackcurant. Dibuat dengan daun teh pilihan dan sari buah. Minuman teh yang praktis untuk menghilangkan haus dan menyegarkan harimu.",
                "cost_price" => 2700,
                "sell_price" => 3900,
                "is_active" => true,
                "image_url" => "https://cdn-klik.klikindomaret.com/klik-catalog/product/20066454_1.jpg",
                "stock" => 50,
                "units" => []
            ],
            [
                "name" => "Chiki Snack Balls Chicken 200g",
                "category_id" => 2,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Chiki kesukaan anak indonesia, rasa kaldu ayam.",
                "cost_price" => 21000,
                "sell_price" => 22900,
                "is_active" => true,
                "image_url" => "https://cdn-klik.klikindomaret.com/klik-catalog/product/20101932_1.jpg",
                "stock" => 30,
                "units" => []
            ],
            [
                "name" => "Rin-Bee Snack Stick Keju 130g",
                "category_id" => 2,
                "base_unit_id" => 1,
                "location_id" => 1,
                "sku" => null,
                "code" => null,
                "description" => "Oishi Rin-bee stick rasa keju. Produk makanan ringan berkualitas dengan rasa keju yang lembut cocok untuk menemani waktu luang anda",
                "cost_price" => 15000,
                "sell_price" => 15200,
                "is_active" => true,
                "image_url" => "https://cdn-klik.klikindomaret.com/klik-catalog/product/20119036_1.jpg",
                "stock" => 30,
                "units" => []
            ],
        ]);

        $products->each(function ($product) {
            $slug = Str::slug($product['name']);
            $image_path = $this->downloadImage(
                $product['image_url'],
                'product',
                'prod-' . $slug
            );

            $res_insert = Product::create([
                "name" => $product['name'],
                "category_id" => $product['category_id'],
                "base_unit_id" => $product['base_unit_id'],
                "location_id" => $product['location_id'],
                "sku" => $product['sku'],
                "code" => $product['code'],
                "description" => $product['description'],
                "cost_price" => $product['cost_price'],
                "sell_price" => $product['sell_price'],
                "is_active" => $product['is_active'],
                'image' => $image_path,
            ]);

            if ($product['stock']) {
                Stock::create([
                    'product_id' => $res_insert->id,
                    'qty' => $product['stock'],
                ]);

                StockMovement::create([
                    'product_id' => $res_insert->id,
                    'qty' => $product['stock'],
                    'reference_type' => StockMovementReferenceType::ADJUSTMENT->value,
                    'remark' => 'IN STOCK PRODUK BARU',
                ]);
            }

            if ($product['units']) {
                foreach ($product['units'] as $row) {
                    ProductUnit::create([
                        'product_id' => $res_insert->id,
                        'unit_id' => $row['unit'],
                        'multiplier' => $row['multiplier'],
                        'sell_price' => $row['sell_price'],
                    ]);
                }
            }

            return $product;
        })->keyBy('name');
    }

    private function downloadImage(string $url, string $folder, string $filename): ?string
    {
        try {
            $this->command->info("Downloading: {$filename}...");

            $response = Http::timeout(30)->get($url);

            if ($response->successful()) {
                $extension = 'jpg';
                $full_filename = $filename . '.' . $extension;
                $file_path = "$folder/$full_filename";
                Storage::disk('public')->put(
                    $file_path,
                    $response->body()
                );

                return $file_path;
            }
        } catch (\Exception $e) {
            $this->command->warn("Failed to download {$filename}: " . $e->getMessage());
        }
        return null;
    }
}
