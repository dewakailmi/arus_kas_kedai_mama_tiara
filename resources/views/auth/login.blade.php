@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h1 class="text-xl font-semibold tracking-tight">Login</h1>
        <p class="mt-1 text-sm text-slate-600">Masuk untuk mengelola transaksi dan laporan.</p>

        <form class="mt-5 space-y-4" method="post" action="{{ route('login.submit') }}">
            @csrf

            <div>
                <label class="text-sm font-medium text-slate-700">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="mt-1 block w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 {{ $errors->has('email') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-500/20' : 'border-slate-300 focus:border-slate-400 focus:ring-slate-900/10' }}"
                >
                @error('email')
                    <div class="mt-1 text-sm text-rose-700">{{ $message }}</div>
                @enderror
            </div>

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

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input class="h-4 w-4 rounded border-slate-300 text-slate-900" type="checkbox" value="1" id="remember" name="remember">
                Remember me
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition">
                Masuk
            </button>
        </form>

        <div class="mt-4 text-sm text-slate-600">
            Belum punya akun staff?
            <a class="font-semibold text-slate-900 hover:underline" href="{{ route('register') }}">Register</a>
        </div>
    </div>
</div>
@endsection
