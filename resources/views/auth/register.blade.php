<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Daftar - Sistem Pelanggan</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
    <main class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-xl dark:border-gray-800 dark:bg-gray-900">
        <p class="text-sm font-semibold uppercase text-indigo-600 dark:text-indigo-400">Sistem Pelanggan</p>
        <h1 class="mt-2 text-2xl font-bold">Buat akun</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftarkan akun untuk mengelola data pelanggan.</p>

        <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <label class="block text-sm font-medium">Nama lengkap
                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-700 dark:bg-gray-950" />
                @error('name')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror
            </label>
            <label class="block text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-700 dark:bg-gray-950" />
                @error('email')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror
            </label>
            <label class="block text-sm font-medium">Password
                <input type="password" name="password" required autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-700 dark:bg-gray-950" />
                @error('password')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror
            </label>
            <label class="block text-sm font-medium">Konfirmasi password
                <input type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-700 dark:bg-gray-950" />
            </label>
            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white transition hover:bg-indigo-500">Daftar</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-300">Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Masuk</a></p>
    </main>
</body>
</html>
