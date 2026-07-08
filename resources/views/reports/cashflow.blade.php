@extends('layouts.app')

@section('content')
<div>
    <h1 class="text-xl font-semibold tracking-tight">Laporan Arus Kas</h1>
    <p class="mt-1 text-sm text-slate-600">Rekap pemasukan, pengeluaran, dan saldo per periode.</p>
</div>

<form class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm" method="get" action="{{ route('reports.cashflow') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-3">
            <label class="text-sm font-medium text-slate-700">Periode</label>
            <select class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="period">
                <option value="daily" @selected($period==='daily')>Harian</option>
                <option value="weekly" @selected($period==='weekly')>Mingguan</option>
                <option value="monthly" @selected($period==='monthly')>Bulanan</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label class="text-sm font-medium text-slate-700">Dari tanggal</label>
            <input type="date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="start_date" value="{{ $startDate }}">
        </div>
        <div class="sm:col-span-3">
            <label class="text-sm font-medium text-slate-700">Sampai tanggal</label>
            <input type="date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="end_date" value="{{ $endDate }}">
        </div>
        <div class="sm:col-span-3">
            <div class="flex flex-wrap gap-2">
                <button class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" type="submit">Tampilkan</button>
                <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('reports.cashflow') }}">Reset</a>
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
        <h2 class="text-sm font-semibold text-slate-900">Grafik Arus Kas ({{ $period==='daily' ? 'Harian' : ($period==='weekly' ? 'Mingguan' : 'Bulanan') }})</h2>
        <div class="text-xs text-slate-500">Hover untuk detail, klik legend untuk hide/show</div>
    </div>
    <div class="mt-3" style="height: 340px;">
        <canvas id="cashflowReportChart"></canvas>
    </div>
</div>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Periode</th>
                    <th class="px-3 py-2 text-right">Kas Masuk</th>
                    <th class="px-3 py-2 text-right">Kas Keluar</th>
                    <th class="px-3 py-2 text-right">Saldo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($reportRows as $r)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-3 py-2">{{ $r['label'] }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($r['income'], 0, ',', '.') }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($r['expense'], 0, ',', '.') }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($r['balance'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-6 text-center text-slate-500">Belum ada data pada periode yang dipilih.</td>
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
    const el = document.getElementById('cashflowReportChart');
    if (!el) return;

    if (typeof Chart === 'undefined') return;

    const toRgb = (cssColor) => {
        const m = String(cssColor || '').match(/rgba?\((\d+)\s*,\s*(\d+)\s*,\s*(\d+)/i);
        return m ? `${m[1]},${m[2]},${m[3]}` : null;
    };

    // Fallback sesuai Tailwind:
    // emerald-600: rgb(5,150,105)
    // rose-600:   rgb(225,29,72)
    const FALLBACK_INCOME = '5,150,105';
    const FALLBACK_EXPENSE = '225,29,72';

    const readRgbFromEl = (id, fallbackRgb) => {
        const node = document.getElementById(id);
        if (!node) return fallbackRgb;

        const rgb = toRgb(getComputedStyle(node).color);
        if (!rgb) return fallbackRgb;

        // Kalau ternyata kebaca default hitam, pakai fallback
        if (rgb === '0,0,0') return fallbackRgb;

        return rgb;
    };

    const incomeRgb = readRgbFromEl('tw-income-color', FALLBACK_INCOME);
    const expenseRgb = readRgbFromEl('tw-expense-color', FALLBACK_EXPENSE);

    const incomeColor = `rgb(${incomeRgb})`;
    const expenseColor = `rgb(${expenseRgb})`;
    const incomeBg = `rgba(${incomeRgb}, 0.7)`;
    const expenseBg = `rgba(${expenseRgb}, 0.7)`;

    const rows = @json($reportRows);
    const labels = rows.map(r => r.label);
    const income = rows.map(r => Number(r.income || 0));
    const expense = rows.map(r => Number(r.expense || 0));

    new Chart(el, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Kas Masuk',
                    data: income,
                    backgroundColor: incomeBg,
                    borderColor: incomeColor,
                    borderWidth: 1,
                },
                {
                    label: 'Kas Keluar',
                    data: expense,
                    backgroundColor: expenseBg,
                    borderColor: expenseColor,
                    borderWidth: 1,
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
})();
</script>
@endsection
