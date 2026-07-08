@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-lg">
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h1 class="text-xl font-semibold tracking-tight">Register Akun Staff</h1>
        <p class="mt-1 text-sm text-slate-600">Buat akun staff untuk input transaksi harian.</p>

        <form class="mt-5 space-y-4" method="post" action="{{ route('register.submit') }}">
            @csrf

            <div>
                <label class="text-sm font-medium text-slate-700">Nama</label>
                <input
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="100"
                    autofocus
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('name') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}"
                >
                @error('name')
                    <div class="mt-1 text-sm text-rose-700">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="100"
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('email') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}"
                >
                @error('email')
                    <div class="mt-1 text-sm text-rose-700">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('password') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}"
                    >
                    @error('password')
                        <div class="mt-1 text-sm text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10"
                    >
                </div>
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition">
                Buat Akun
            </button>
        </form>

        <div class="mt-4 text-sm text-slate-600">
            Sudah punya akun?
            <a class="font-semibold text-slate-900 hover:underline" href="{{ route('login') }}">Login</a>
        </div>

        <div class="mt-2 text-sm text-slate-500">
            Catatan: registrasi ini membuat akun dengan role <span class="font-semibold text-slate-700">staff</span>.
        </div>
    </div>
</div>
@endsection
