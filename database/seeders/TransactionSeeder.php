<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'owner@kedaimamatiara.com')->first();
        $staff = User::where('email', 'staff@kedaimamatiara.com')->first();

        if (!$owner || !$staff) {
            return;
        }

        $incomeCat = Category::where('type', 'income')->orderBy('id')->first();
        $expenseCat = Category::where('type', 'expense')->orderBy('id')->first();

        if (!$incomeCat || !$expenseCat) {
            return;
        }

        // Buat data contoh 14 hari terakhir (pemasukan harian + pengeluaran beberapa hari)
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();

            Transaction::updateOrCreate(
                ['transaction_date' => $date, 'type' => 'income', 'description' => 'Penjualan harian (contoh)'],
                [
                    'amount' => 150000 + ($i * 5000),
                    'category_id' => $incomeCat->id,
                    'user_id' => $staff->id,
                ]
            );

            if ($i % 3 === 0) {
                Transaction::updateOrCreate(
                    ['transaction_date' => $date, 'type' => 'expense', 'description' => 'Belanja bahan baku (contoh)'],
                    [
                        'amount' => 60000 + ($i * 2000),
                        'category_id' => $expenseCat->id,
                        'user_id' => $staff->id,
                    ]
                );
            }

            if ($i % 7 === 0) {
                Transaction::updateOrCreate(
                    ['transaction_date' => $date, 'type' => 'expense', 'description' => 'Operasional mingguan (contoh)'],
                    [
                        'amount' => 40000 + ($i * 1000),
                        'category_id' => $expenseCat->id,
                        'user_id' => $owner->id,
                    ]
                );
            }
        }
    }
}
