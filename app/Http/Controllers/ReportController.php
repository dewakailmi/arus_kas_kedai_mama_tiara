<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function cashflow(Request $request)
    {
        // Ambil periode laporan dari request, default 'daily' (harian)
        $period = $request->input('period', 'daily');
        // Validasi periode yang diizinkan: daily, weekly, monthly
        if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        // Ambil dan parse tanggal filter dari request
        $start = $request->date('start_date');
        $end = $request->date('end_date');

        // Query dasar untuk transaksi
        $baseQuery = Transaction::query();
        $user = auth()->user();
        
        // Filter berdasarkan role: staff hanya melihat transaksi mereka sendiri
        if (!($user instanceof User && $user->isOwner())) {
            $baseQuery->where('user_id', auth()->id());
        }
        
        // Filter berdasarkan tanggal mulai
        if ($start) {
            $baseQuery->whereDate('transaction_date', '>=', $start);
        }
        
        // Filter berdasarkan tanggal akhir
        if ($end) {
            $baseQuery->whereDate('transaction_date', '<=', $end);
        }

        // Hitung total pemasukan dan pengeluaran
        $totalIncome = (clone $baseQuery)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $baseQuery)->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense; // Saldo keseluruhan

        // Tentukan grouping key berdasarkan periode yang dipilih
        // Menggunakan match expression untuk SQL grouping yang berbeda
        $groupSelect = match ($period) {
            'weekly' => "YEARWEEK(transaction_date, 3)", // Mingguan dengan standar ISO (mode 3)
            'monthly' => "DATE_FORMAT(transaction_date, '%Y-%m')", // Bulanan format YYYY-MM
            default => 'transaction_date', // Harian menggunakan tanggal langsung
        };

        // Query untuk data terkelompok berdasarkan periode
        $rows = (clone $baseQuery)
            ->selectRaw("{$groupSelect} as period_key")
            ->selectRaw("SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as total_income")
            ->selectRaw("SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as total_expense")
            ->groupBy(DB::raw($groupSelect)) // Grouping menggunakan raw SQL
            ->orderBy('period_key')
            ->get();

        // Format data untuk ditampilkan di view
        $reportRows = $rows->map(function ($row) use ($period) {
            $income = (float) $row->total_income;
            $expense = (float) $row->total_expense;

            $label = (string) $row->period_key;
            
            // Format label khusus untuk periode mingguan
            if ($period === 'weekly') {
                $key = (int) $row->period_key;
                $year = intdiv($key, 100); // Ambil tahun (4 digit pertama)
                $week = $key % 100; // Ambil minggu (2 digit terakhir)
                $label = sprintf('%d-W%02d', $year, $week); // Format: 2024-W52
            }

            return [
                'label' => $label,
                'income' => $income,
                'expense' => $expense,
                'balance' => $income - $expense, // Saldo per periode
            ];
        });

        // Return view dengan semua data yang diperlukan
        return view('reports.cashflow', [
            'period' => $period,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'reportRows' => $reportRows,
        ]);
    }
}