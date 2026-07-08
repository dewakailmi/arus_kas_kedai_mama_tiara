@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Kategori</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola kategori pemasukan dan pengeluaran.</p>
    </div>
    <a class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" href="{{ route('categories.create') }}">Tambah</a>
</div>

<form class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm" method="get" action="{{ route('categories.index') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-4">
            <label class="text-sm font-medium text-slate-700">Tipe</label>
            <select class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10" name="type">
                <option value="">Semua</option>
                <option value="income" @selected($type==='income')>Kas Masuk</option>
                <option value="expense" @selected($type==='expense')>Kas Keluar</option>
            </select>
        </div>
        <div class="sm:col-span-8">
            <div class="flex flex-wrap gap-2">
                <button class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" type="submit">Filter</button>
                <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('categories.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Nama</th>
                    <th class="px-3 py-2">Tipe</th>
                    <th class="px-3 py-2">Deskripsi</th>
                    <th class="px-3 py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($categories as $c)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-3 py-2 font-medium text-slate-900">{{ $c->name }}</td>
                    <td class="px-3 py-2">
                        @if($c->type === 'income')
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Kas Masuk</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-800">Kas Keluar</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-slate-600">{{ $c->description }}</td>
                    <td class="px-3 py-2 text-right">
                        <div class="flex justify-end gap-2">
                            <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('categories.edit', $c) }}">Edit</a>
                            @if($c->transactions_count > 0)
                                <button class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-400 cursor-not-allowed opacity-60" title="Kategori tidak bisa dihapus karena sudah dipakai transaksi" disabled>Hapus</button>
                            @else
                                <form method="post" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition" type="submit">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-6 text-center text-slate-500">Belum ada kategori.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</div>
@endsection
