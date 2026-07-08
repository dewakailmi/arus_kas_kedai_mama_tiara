<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter tanggal filter dari request
        $start = $request->date('start_date');
        $end = $request->date('end_date');

        // Query dasar untuk transaksi
        $query = Transaction::query();
        $user = auth()->user();
        
        // Filter berdasarkan hak akses: staff hanya melihat transaksi mereka sendiri
        if (!($user instanceof User && $user->isOwner())) {
            $query->where('user_id', auth()->id());
        }
        
        // Filter berdasarkan tanggal mulai
        if ($start) {
            $query->whereDate('transaction_date', '>=', $start);
        }
        
        // Filter berdasarkan tanggal akhir
        if ($end) {
            $query->whereDate('transaction_date', '<=', $end);
        }

        // Hitung total pemasukan (income)
        $totalIncome = (clone $query)->where('type', 'income')->sum('amount');
        
        // Hitung total pengeluaran (expense)
        $totalExpense = (clone $query)->where('type', 'expense')->sum('amount');
        
        // Hitung saldo bersih (pemasukan - pengeluaran)
        $balance = $totalIncome - $totalExpense;

        // Ambil 10 transaksi terbaru dengan relasi category dan user
        $latestTransactions = (clone $query)
            ->with(['category', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        // Query terpisah untuk data chart (grafik)
        $chartQuery = Transaction::query();
        
        // Filter hak akses untuk chart
        if (!($user instanceof User && $user->isOwner())) {
            $chartQuery->where('user_id', auth()->id());
        }
        
        // Filter tanggal untuk chart
        if ($start || $end) {
            if ($start) {
                $chartQuery->whereDate('transaction_date', '>=', $start);
            }
            if ($end) {
                $chartQuery->whereDate('transaction_date', '<=', $end);
            }
        } else {
            // Default: 30 hari terakhir jika tidak ada filter tanggal
            $chartQuery->whereDate('transaction_date', '>=', now()->subDays(30)->toDateString());
        }

        // Query untuk data chart: grouping per tanggal dengan total income/expense
        $chartRows = $chartQuery
            ->select('transaction_date')
            ->selectRaw("SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as total_income")
            ->selectRaw("SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as total_expense")
            ->groupBy('transaction_date')
            ->orderBy('transaction_date')
            ->get();

        // Format data untuk JavaScript chart (Chart.js)
        $chartLabels = $chartRows->pluck('transaction_date')->map(fn ($d) => (string) $d)->values();
        $chartIncome = $chartRows->pluck('total_income')->map(fn ($v) => (float) $v)->values();
        $chartExpense = $chartRows->pluck('total_expense')->map(fn ($v) => (float) $v)->values();

        // Query breakdown income per kategori untuk pie chart
        $incomeByCategory = (clone $query)
            ->where('transactions.type', 'income')
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category_name, SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Query breakdown expense per kategori untuk pie chart
        $expenseByCategory = (clone $query)
            ->where('transactions.type', 'expense')
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category_name, SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Return view dengan semua data yang diperlukan
        return view('dashboard.index', [
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'latestTransactions' => $latestTransactions,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
            'chartLabels' => $chartLabels,
            'chartIncome' => $chartIncome,
            'chartExpense' => $chartExpense,
            'incomeByCategory' => $incomeByCategory,
            'expenseByCategory' => $expenseByCategory,
        ]);
    }
}