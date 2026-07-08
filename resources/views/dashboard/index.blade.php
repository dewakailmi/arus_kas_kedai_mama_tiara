@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-600">Ringkasan arus kas dan transaksi terbaru.</p>
    </div>
    <a class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" href="{{ route('transactions.create') }}">
        Tambah Transaksi
    </a>
</div>

<form class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm" method="get" action="{{ route('dashboard') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-4">
            <label class="text-sm font-medium text-slate-700">Dari tanggal</label>
            <input type="date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="start_date" value="{{ $startDate }}">
        </div>
        <div class="sm:col-span-4">
            <label class="text-sm font-medium text-slate-700">Sampai tanggal</label>
            <input type="date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="end_date" value="{{ $endDate }}">
        </div>
        <div class="sm:col-span-4">
            <div class="flex gap-2">
                <button class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" type="submit">Filter</button>
                <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('dashboard') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="text-sm text-slate-600">Total Kas Masuk</div>
        <div class="mt-1 text-2xl font-semibold tracking-tight">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="text-sm text-slate-600">Total Kas Keluar</div>
        <div class="mt-1 text-2xl font-semibold tracking-tight">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="text-sm text-slate-600">Saldo</div>
        <div class="mt-1 text-2xl font-semibold tracking-tight">Rp {{ number_format($balance, 0, ',', '.') }}</div>
    </div>
</div>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-sm font-semibold text-slate-900">Tren Arus Kas</h2>
        <div class="text-xs text-slate-500">Hover untuk detail, klik legend untuk hide/show</div>
    </div>
    <div class="mt-3" style="height: 320px;">
        <canvas id="cashflowChart"></canvas>
    </div>
</div>

{{-- Pie Charts: Breakdown per Kategori --}}
<div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
    {{-- Pie chart: Komposisi Kas Masuk --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-sm font-semibold text-slate-900">Komposisi Kas Masuk per Kategori</h2>
            <span class="text-xs text-slate-500">Hover untuk detail</span>
        </div>
        @if($incomeByCategory->isEmpty())
            <div class="mt-6 text-center text-sm text-slate-400 py-8">Belum ada data kas masuk.</div>
        @else
            <div class="mt-3" style="height: 260px;">
                <canvas id="incomePieChart"></canvas>
            </div>
        @endif
    </div>

    {{-- Pie chart: Komposisi Kas Keluar --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-sm font-semibold text-slate-900">Komposisi Kas Keluar per Kategori</h2>
            <span class="text-xs text-slate-500">Hover untuk detail</span>
        </div>
        @if($expenseByCategory->isEmpty())
            <div class="mt-6 text-center text-sm text-slate-400 py-8">Belum ada data kas keluar.</div>
        @else
            <div class="mt-3" style="height: 260px;">
                <canvas id="expensePieChart"></canvas>
            </div>
        @endif
    </div>
</div>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="flex items-center justify-between">
        <h2 class="text-sm font-semibold text-slate-900">Transaksi Terbaru</h2>
        <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('transactions.index') }}">Lihat semua</a>
    </div>

    <div class="mt-3 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Tanggal</th>
                    <th class="px-3 py-2">Tipe</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Keterangan</th>
                    <th class="px-3 py-2 text-right">Nominal</th>
                    <th class="px-3 py-2">Input</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($latestTransactions as $t)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-3 py-2 whitespace-nowrap">{{ $t->transaction_date->format('Y-m-d') }}</td>
                    <td class="px-3 py-2">
                        @if($t->type === 'income')
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Masuk</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-800">Keluar</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">{{ $t->category?->name }}</td>
                    <td class="px-3 py-2 text-slate-700">{{ $t->description }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ $t->user?->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-6 text-center text-slate-500">Belum ada transaksi.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
(() => {
    // ============================================================
    // LINE CHART: Tren Arus Kas
    // ============================================================
    const ctx = document.getElementById('cashflowChart');
    if (!ctx) return;

    if (typeof Chart === 'undefined') return;

    const toRgb = (cssColor) => {
        const m = String(cssColor || '').match(/rgba?\((\d+)\s*,\s*(\d+)\s*,\s*(\d+)/i);
        return m ? `${m[1]},${m[2]},${m[3]}` : null;
    };

    // Tailwind fallback:
    // emerald-600: rgb(5,150,105)
    // rose-600:   rgb(225,29,72)
    const FALLBACK_INCOME = '5,150,105';
    const FALLBACK_EXPENSE = '225,29,72';

    const readRgbFromEl = (id, fallbackRgb) => {
        const node = document.getElementById(id);
        if (!node) return fallbackRgb;

        const rgb = toRgb(getComputedStyle(node).color);
        if (!rgb) return fallbackRgb;

        // kalau kebaca hitam, pakai fallback
        if (rgb === '0,0,0') return fallbackRgb;

        return rgb;
    };

    const incomeRgb = readRgbFromEl('tw-income-color', FALLBACK_INCOME);
    const expenseRgb = readRgbFromEl('tw-expense-color', FALLBACK_EXPENSE);

    const incomeColor = `rgb(${incomeRgb})`;
    const expenseColor = `rgb(${expenseRgb})`;
    const incomeBg = `rgba(${incomeRgb}, 0.15)`;
    const expenseBg = `rgba(${expenseRgb}, 0.15)`;

    const labels = @json($chartLabels);
    const incomeData = @json($chartIncome);
    const expenseData = @json($chartExpense);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Kas Masuk',
                    data: incomeData,
                    borderColor: incomeColor,
                    backgroundColor: incomeBg,
                    tension: 0.25,
                    fill: true,
                    pointRadius: 2,
                },
                {
                    label: 'Kas Keluar',
                    data: expenseData,
                    borderColor: expenseColor,
                    backgroundColor: expenseBg,
                    tension: 0.25,
                    fill: true,
                    pointRadius: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.dataset.label}: Rp ${Number(ctx.parsed.y || 0).toLocaleString('id-ID')}`
                    }
                },
                legend: { display: true },
            },
            scales: {
                y: {
                    ticks: {
                        callback: (v) => `Rp ${Number(v).toLocaleString('id-ID')}`,
                    }
                }
            }
        }
    });

    // ============================================================
    // PIE CHARTS: Komposisi per Kategori
    // ============================================================
    const PIE_PALETTE = [
        '#6366f1','#22c55e','#f59e0b','#14b8a6','#f43f5e',
        '#a855f7','#3b82f6','#ec4899','#10b981','#f97316',
    ];

    const buildPie = (canvasId, rawData) => {
        const el = document.getElementById(canvasId);
        if (!el || !rawData || rawData.length === 0) return;

        const pieLabels = rawData.map(r => r.category_name);
        const pieValues = rawData.map(r => parseFloat(r.total));
        const pieColors = rawData.map((_, i) => PIE_PALETTE[i % PIE_PALETTE.length]);
        const total = pieValues.reduce((a, b) => a + b, 0);

        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieValues,
                    backgroundColor: pieColors,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 12,
                            font: { size: 11 },
                        },
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const val = ctx.parsed;
                                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                return ` Rp ${Number(val).toLocaleString('id-ID')} (${pct}%)`;
                            },
                        },
                    },
                },
            },
        });
    };

    buildPie('incomePieChart',  @json($incomeByCategory));
    buildPie('expensePieChart', @json($expenseByCategory));

})();
</script>
@endsection
