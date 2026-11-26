<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>if (localStorage.theme === 'dark' || (!('theme' in localStorage) && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');</script>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <title>@yield('title') - {{ config('app.name') }}</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4 text-slate-900 dark:bg-slate-900 dark:text-white">
    <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-950 sm:p-8">
        <div class="mb-6 flex items-start justify-between">
            <div><p class="text-sm font-semibold text-indigo-600">Sport Center</p><h1 class="mt-2 text-2xl font-bold">@yield('heading')</h1></div>
            <button type="button" data-theme-toggle class="rounded-xl border border-slate-300 p-2 text-sm dark:border-slate-700">Tema</button>
        </div>
        @yield('content')
    </main>
</body>
</html>
