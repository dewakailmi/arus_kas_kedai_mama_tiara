@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Transaksi</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola pemasukan dan pengeluaran.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row">
        <a class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500 transition" href="{{ route('transactions.create', ['type' => 'income']) }}">Tambah Masuk</a>
        <a class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500 transition" href="{{ route('transactions.create', ['type' => 'expense']) }}">Tambah Keluar</a>
    </div>
</div>

<form class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm" method="get" action="{{ route('transactions.index') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-4">
            <label class="text-sm font-medium text-slate-700">Cari keterangan</label>
            <input class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="q" value="{{ $q }}" placeholder="contoh: kopi, listrik">
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-medium text-slate-700">Tipe</label>
            <select class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="type">
                <option value="">Semua</option>
                <option value="income" @selected($type==='income')>Masuk</option>
                <option value="expense" @selected($type==='expense')>Keluar</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label class="text-sm font-medium text-slate-700">Kategori</label>
            <select class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="category_id">
                <option value="">Semua</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected((string)$categoryId === (string)$c->id)>
                        {{ $c->type === 'income' ? 'Masuk' : 'Keluar' }} - {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-medium text-slate-700">Dari</label>
            <input type="date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="start_date" value="{{ $startDate }}">
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-medium text-slate-700">Sampai</label>
            <input type="date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="end_date" value="{{ $endDate }}">
        </div>
        <div class="sm:col-span-12">
            <div class="flex flex-wrap gap-2">
                <button class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" type="submit">Filter</button>
                <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('transactions.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Tanggal</th>
                    <th class="px-3 py-2">Tipe</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Keterangan</th>
                    <th class="px-3 py-2 text-right">Nominal</th>
                    <th class="px-3 py-2">Input</th>
                    <th class="px-3 py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($transactions as $t)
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
                    <td class="px-3 py-2 text-right">
                        <div class="flex justify-end gap-2">
                            <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('transactions.edit', $t) }}">Edit</a>
                            <form method="post" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('delete')
                                <button class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-3 py-6 text-center text-slate-500">Belum ada transaksi.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
