@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Edit Transaksi</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui data transaksi.</p>
    </div>
    <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('transactions.index') }}">Kembali</a>
</div>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <form method="post" action="{{ route('transactions.update', $transaction) }}">
        @csrf
        @method('put')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
            <div class="sm:col-span-3">
                <label class="text-sm font-medium text-slate-700">Tanggal</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" required
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('transaction_date') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">
                @error('transaction_date')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <div class="sm:col-span-3">
                <label class="text-sm font-medium text-slate-700">Tipe</label>
                <select id="txType" name="type" required
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('type') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">
                    <option value="income" @selected(old('type', $transaction->type)==='income')>Kas Masuk</option>
                    <option value="expense" @selected(old('type', $transaction->type)==='expense')>Kas Keluar</option>
                </select>
                @error('type')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <div class="sm:col-span-3">
                <label class="text-sm font-medium text-slate-700">Kategori</label>
                <select id="txCategory" name="category_id" required
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('category_id') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" data-type="{{ $c->type }}" @selected((string)old('category_id', $transaction->category_id)===(string)$c->id)>
                            {{ $c->type === 'income' ? 'Masuk' : 'Keluar' }} - {{ $c->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <div class="sm:col-span-3">
                <label class="text-sm font-medium text-slate-700">Nominal</label>
                <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $transaction->amount) }}" required
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('amount') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">
                @error('amount')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <div class="sm:col-span-12">
                <label class="text-sm font-medium text-slate-700">Keterangan</label>
                <textarea name="description" rows="3" required
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('description') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">{{ old('description', $transaction->description) }}</textarea>
                @error('description')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <div class="sm:col-span-12">
                <button class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" type="submit">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
(() => {
    const typeEl = document.getElementById('txType');
    const catEl = document.getElementById('txCategory');
    if (!typeEl || !catEl) return;

    const refresh = () => {
        const type = typeEl.value;
        let firstVisibleValue = '';

        [...catEl.options].forEach((opt) => {
            if (!opt.value) return;
            const optType = opt.getAttribute('data-type');
            const visible = !optType || optType === type;
            opt.hidden = !visible;
            if (visible && !firstVisibleValue) firstVisibleValue = opt.value;
        });

        const selected = catEl.options[catEl.selectedIndex];
        if (selected && selected.value && !selected.hidden) return;

        catEl.value = firstVisibleValue;
    };

    typeEl.addEventListener('change', refresh);
    refresh();
})();
</script>
@endsection
