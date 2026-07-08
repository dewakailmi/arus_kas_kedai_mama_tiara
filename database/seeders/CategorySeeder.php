<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['id' => 1, 'name' => 'Penjualan Kopi', 'type' => 'income', 'description' => 'Pendapatan dari penjualan kopi'],
            ['id' => 2, 'name' => 'Penjualan Makanan', 'type' => 'income', 'description' => 'Pendapatan dari penjualan makanan'],
            ['id' => 3, 'name' => 'Lain-lain Pendapatan', 'type' => 'income', 'description' => 'Pendapatan lainnya'],
            ['id' => 4, 'name' => 'Bahan Baku', 'type' => 'expense', 'description' => 'Pengeluaran untuk bahan baku kopi dan makanan'],
            ['id' => 5, 'name' => 'Gaji Karyawan', 'type' => 'expense', 'description' => 'Pengeluaran untuk gaji karyawan'],
            ['id' => 6, 'name' => 'Listrik & Air', 'type' => 'expense', 'description' => 'Pengeluaran untuk utilitas'],
            ['id' => 7, 'name' => 'Sewa Tempat', 'type' => 'expense', 'description' => 'Pengeluaran untuk sewa tempat'],
            ['id' => 8, 'name' => 'Operasional', 'type' => 'expense', 'description' => 'Pengeluaran operasional lainnya'],
        ];

        foreach ($items as $item) {
            Category::updateOrCreate(['id' => $item['id']], $item);
        }
    }
}
