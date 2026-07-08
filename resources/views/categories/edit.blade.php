@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Edit Kategori</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui kategori transaksi.</p>
    </div>
    <a class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50 transition" href="{{ route('categories.index') }}">Kembali</a>
</div>

<div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <form method="post" action="{{ route('categories.update', $category) }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label class="text-sm font-medium text-slate-700">Nama</label>
            <input name="name" value="{{ old('name', $category->name) }}" required maxlength="100"
                class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('name') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">
            @error('name')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Tipe</label>
            <select name="type" required
                class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('type') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">
                <option value="income" @selected(old('type', $category->type)==='income')>Kas Masuk</option>
                <option value="expense" @selected(old('type', $category->type)==='expense')>Kas Keluar</option>
            </select>
            @error('type')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea name="description" rows="3"
                class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('description') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}">{{ old('description', $category->description) }}</textarea>
            @error('description')<div class="mt-1 text-sm text-rose-700">{{ $message }}</div>@enderror
        </div>

        <button class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition" type="submit">Simpan</button>
    </form>
</div>
@endsection
