<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 *
 * Mengisi database dengan data awal.
 * Menerapkan: Array data dummy (poin f), pengulangan foreach (poin d)
 *
 * @package Database\Seeders
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder
     *
     * @return void
     */
    public function run(): void
    {
        // ==========================================
        // 1. BUAT USER
        // Array data user (poin f)
        // ==========================================
        $users = [
            [
                'name'      => 'Administrator',
                'email'     => 'admin@inventory.com',
                'password'  => Hash::make('password123'),
                'role'      => 'admin',
                'is_active' => true,
            ],
            [
                'name'      => 'Staff Gudang',
                'email'     => 'staff@inventory.com',
                'password'  => Hash::make('password123'),
                'role'      => 'staff',
                'is_active' => true,
            ],
        ];

        // Loop foreach untuk insert users (poin d - pengulangan)
        foreach ($users as $userData) {
            User::create($userData);
        }

        // ==========================================
        // 2. BUAT KATEGORI
        // Array data kategori (poin f)
        // ==========================================
        $categories = [
            ['name' => 'Elektronik',       'code' => 'ELK', 'description' => 'Produk elektronik dan gadget'],
            ['name' => 'Alat Tulis',       'code' => 'ATK', 'description' => 'Alat tulis kantor'],
            ['name' => 'Makanan & Minuman','code' => 'FNB', 'description' => 'Produk makanan dan minuman'],
            ['name' => 'Peralatan Rumah',  'code' => 'PRH', 'description' => 'Peralatan dan perlengkapan rumah'],
            ['name' => 'Pakaian',          'code' => 'PKN', 'description' => 'Pakaian dan aksesoris'],
        ];

        $createdCategories = [];
        foreach ($categories as $catData) {
            $catData['is_active']  = true;
            $catData['created_by'] = 1;
            $createdCategories[]   = Category::create($catData);
        }

        // ==========================================
        // 3. BUAT PRODUK
        // Array data produk (poin f)
        // ==========================================
        $products = [
            // Elektronik
            [
                'category_id' => $createdCategories[0]->id,
                'name'        => 'Laptop ASUS VivoBook 15',
                'sku'         => 'ELK-LPT-001',
                'price'       => 7500000,
                'stock'       => 15,
                'min_stock'   => 3,
                'unit'        => 'pcs',
            ],
            [
                'category_id' => $createdCategories[0]->id,
                'name'        => 'Mouse Wireless Logitech',
                'sku'         => 'ELK-MSE-001',
                'price'       => 250000,
                'stock'       => 50,
                'min_stock'   => 10,
                'unit'        => 'pcs',
            ],
            [
                'category_id' => $createdCategories[0]->id,
                'name'        => 'Keyboard Mechanical RGB',
                'sku'         => 'ELK-KBD-001',
                'price'       => 450000,
                'stock'       => 2,
                'min_stock'   => 5,
                'unit'        => 'pcs',
            ],
            // ATK
            [
                'category_id' => $createdCategories[1]->id,
                'name'        => 'Kertas HVS A4 80gr',
                'sku'         => 'ATK-HVS-001',
                'price'       => 55000,
                'stock'       => 200,
                'min_stock'   => 20,
                'unit'        => 'rim',
            ],
            [
                'category_id' => $createdCategories[1]->id,
                'name'        => 'Pulpen Pilot G-2 Biru',
                'sku'         => 'ATK-PLN-001',
                'price'       => 15000,
                'stock'       => 0,
                'min_stock'   => 20,
                'unit'        => 'pcs',
            ],
            // Makanan
            [
                'category_id' => $createdCategories[2]->id,
                'name'        => 'Air Mineral Aqua 600ml',
                'sku'         => 'FNB-AIR-001',
                'price'       => 4500,
                'stock'       => 144,
                'min_stock'   => 24,
                'unit'        => 'botol',
            ],
            // Peralatan Rumah
            [
                'category_id' => $createdCategories[3]->id,
                'name'        => 'Sapu Lantai Bulu Halus',
                'sku'         => 'PRH-SPU-001',
                'price'       => 35000,
                'stock'       => 30,
                'min_stock'   => 5,
                'unit'        => 'pcs',
            ],
        ];

        $createdProducts = [];

        // Loop for untuk insert produk (poin d - pengulangan)
        for ($i = 0; $i < count($products); $i++) {
            $products[$i]['is_active']  = true;
            $products[$i]['created_by'] = 1;
            $createdProducts[]          = Product::create($products[$i]);
        }

        // ==========================================
        // 4. BUAT TRANSAKSI SAMPLE
        // ==========================================
        $transactions = [
            [
                'product_id'   => $createdProducts[0]->id,
                'type'         => 'in',
                'quantity'     => 10,
                'price'        => 6500000,
                'reference_no' => 'TRX-IN-SAMPLE-001',
            ],
            [
                'product_id'   => $createdProducts[1]->id,
                'type'         => 'in',
                'quantity'     => 30,
                'price'        => 200000,
                'reference_no' => 'TRX-IN-SAMPLE-002',
            ],
            [
                'product_id'   => $createdProducts[0]->id,
                'type'         => 'out',
                'quantity'     => 2,
                'price'        => 7500000,
                'reference_no' => 'TRX-OUT-SAMPLE-001',
            ],
        ];

        foreach ($transactions as $trxData) {
            $trxData['user_id']     = 1;
            $trxData['created_by']  = 1;
            $trxData['total_price'] = $trxData['quantity'] * $trxData['price'];
            $trxData['notes']       = 'Data sample awal';
            Transaction::create($trxData);
        }

        $this->command->info('✅ Database seeder berhasil! Login: admin@inventory.com / password123');
    }
}
