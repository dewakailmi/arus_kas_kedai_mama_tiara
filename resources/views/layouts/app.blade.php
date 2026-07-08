<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
@php
    $navLink = 'inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition';
    $navLinkActive = 'inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800 transition';
    $btn = 'inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold border border-slate-300 bg-white text-slate-900 hover:bg-slate-50 transition';
    $btnPrimary = 'inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800 transition';
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/80 backdrop-blur">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <nav class="flex flex-wrap items-center justify-between gap-3 py-3">
            <a class="text-sm font-semibold tracking-tight text-slate-900" href="{{ route('dashboard') }}">
                {{ config('app.name') }}
            </a>

            <button id="navToggle" class="sm:hidden inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 hover:bg-slate-50 transition" type="button" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div id="navMenu" class="flex w-full basis-full flex-col gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-sm sm:basis-auto sm:w-auto sm:flex-row sm:items-center sm:gap-4 sm:rounded-none sm:border-0 sm:bg-transparent sm:p-0 sm:shadow-none">
                @auth
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-2">
                        <a class="{{ request()->routeIs('dashboard') ? $navLinkActive : $navLink }}" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="{{ request()->routeIs('transactions.*') ? $navLinkActive : $navLink }}" href="{{ route('transactions.index') }}">Transaksi</a>
                        <a class="{{ request()->routeIs('reports.*') ? $navLinkActive : $navLink }}" href="{{ route('reports.cashflow') }}">Laporan</a>
                        @if(auth()->user()->isOwner())
                            <a class="{{ request()->routeIs('categories.*') ? $navLinkActive : $navLink }}" href="{{ route('categories.index') }}">Kategori</a>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-2">
                        <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700">
                            {{ auth()->user()->name }}
                            <span class="text-slate-500">({{ auth()->user()->role }})</span>
                        </div>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="{{ $btn }} w-full sm:w-auto">Logout</button>
                        </form>
                    </div>
                @else
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-2">
                        <a class="{{ $btn }}" href="{{ route('login') }}">Login</a>
                        <a class="{{ $btnPrimary }}" href="{{ route('register') }}">Register</a>
                    </div>
                @endauth
            </div>
        </nav>
    </div>
</header>

<main class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
    <span id="tw-income-color" class="hidden text-emerald-600"></span>
    <span id="tw-expense-color" class="hidden text-rose-600"></span>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-950">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-950">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/@tailwindcss/browser@4" async></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');
    if (!toggle || !menu) return;

    const setExpanded = (expanded) => {
        toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        if (expanded) {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
        } else {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
        }
    };

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        setExpanded(!expanded);
    });

    const syncWithScreen = () => {
        if (window.matchMedia('(min-width: 640px)').matches) {
            setExpanded(true);
        } else {
            setExpanded(false);
        }
    };

    window.addEventListener('resize', syncWithScreen);
    syncWithScreen();
});
</script>
@yield('scripts')
</body>
</html>
