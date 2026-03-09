<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DATA DUMMY USER (Sesuai 4 Role)
        $users = [
            [
                'name'     => 'Super Admin',
                'email'    => 'super@gmail.com',
                'password' => Hash::make('password'),
                'role'     => 'superadmin',
            ],
            [
                'name'     => 'Admin Gudang',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Petugas Lapangan',
                'email'    => 'petugas@gmail.com',
                'password' => Hash::make('password'),
                'role'     => 'petugas',
            ],
            [
                'name'     => 'Manager Toko',
                'email'    => 'manager@gmail.com',
                'password' => Hash::make('password'),
                'role'     => 'manager',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // 2. DATA DUMMY KATEGORI
        $cat1 = Category::create(['name_category' => 'Elektronik']);
        $cat2 = Category::create(['name_category' => 'Alat Kantor']);

        // 3. DATA DUMMY SUPPLIER
        $sup1 = Supplier::create([
            'name' => 'PT. Elektronik Maju',
            'phone' => '0812345678',
            'address' => 'Jakarta Industrial Estate'
        ]);

        // 4. DATA DUMMY PRODUK (Stok Awal)
        Product::create([
            'name' => 'Laptop ASUS ROG',
            'category_id' => $cat1->id,
            'supplier_id' => $sup1->id,
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'Mouse Logitech',
            'category_id' => $cat1->id,
            'supplier_id' => $sup1->id,
            'stock' => 3, // Ini bakal langsung kena Notifikasi Stok Menipis!
        ]);

        Product::create([
            'name' => 'Kertas A4 80gr',
            'category_id' => $cat2->id,
            'supplier_id' => $sup1->id,
            'stock' => 50,
        ]);
    }
}