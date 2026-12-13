<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Sport Center') - Sport Center</title>
</head>

<body class="min-h-screen bg-gray-100 p-4 font-sans text-gray-900 transition-colors duration-300 dark:bg-gray-950 dark:text-gray-100 sm:p-8">
    <main class="mx-auto max-w-5xl">
        @php
            $navItems = [
                ['label' => 'Lapangan', 'route' => 'lapangan.index', 'pattern' => 'lapangan.*'],
                ['label' => 'Alat Olahraga', 'route' => 'alat.index', 'pattern' => 'alat.*'],
                ['label' => 'Pelatih', 'route' => 'pelatih.index', 'pattern' => 'pelatih.*'],
                ['label' => 'Pelanggan', 'route' => 'pelanggan.index', 'pattern' => 'pelanggan.*'],
                ['label' => 'Pemesanan', 'route' => 'pemesanan.index', 'pattern' => 'pemesanan.*'],
            ];
        @endphp

        <nav aria-label="Navigasi utama"
            class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-lg transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:px-5">
            <a href="{{ route('lapangan.index') }}" class="text-sm font-bold tracking-wide text-indigo-600 dark:text-indigo-400">
                Sport Center
            </a>

            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="rounded-xl px-3.5 py-2 text-sm font-medium transition {{ $active ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <header class="mb-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:flex-row sm:items-center sm:p-6">
            <div>
                <h1 class="text-2xl font-bold tracking-wide">
                    @yield('heading', 'Modul '.($__env->yieldContent('title')))
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    @yield('subtitle', 'Kelola data olahraga.')
                </p>
            </div>

            <div class="flex w-full flex-wrap items-center gap-3 sm:w-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                        Keluar
                    </button>
                </form>

                <button type="button" data-theme-toggle
                    class="group flex items-center justify-center rounded-xl bg-gray-200 p-2.5 text-gray-800 shadow-md transition hover:scale-105 active:scale-95 dark:bg-gray-800 dark:text-yellow-400"
                    title="Ubah Tema" aria-label="Ubah tema">
                    <svg class="hidden h-5 w-5 group-hover:rotate-90 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg class="block h-5 w-5 group-hover:-rotate-12 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                @yield('header-actions')
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-300 bg-emerald-100 px-4 py-3 text-sm text-emerald-800 shadow-lg dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-rose-300 bg-rose-100 px-4 py-3 text-sm text-rose-800 shadow-lg dark:border-rose-800 dark:bg-rose-950 dark:text-rose-300" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-300 bg-rose-100 px-4 py-3 text-sm text-rose-800 shadow-lg dark:border-rose-800 dark:bg-rose-950 dark:text-rose-300" role="alert">
                <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
