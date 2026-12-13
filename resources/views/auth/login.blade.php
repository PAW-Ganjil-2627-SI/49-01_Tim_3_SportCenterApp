<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Masuk - Sport Center</title>
</head>

<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
    <main class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-xl dark:border-gray-800 dark:bg-gray-900">
        <p class="text-sm font-semibold uppercase text-indigo-600 dark:text-indigo-400">Sport Center</p>
        <h1 class="mt-2 text-2xl font-bold">Masuk ke akun</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gunakan akun administrator untuk mengelola Sport Center.</p>

        <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf

            <label class="block text-sm font-medium">
                Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                    class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-700 dark:bg-gray-950">
                @error('email')
                    <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="block text-sm font-medium">
                Password
                <input type="password" name="password" required autocomplete="current-password"
                    class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-700 dark:bg-gray-950">
                @error('password')
                    <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                <input type="checkbox" name="remember" value="1"
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                Ingat saya
            </label>

            <button type="submit"
                class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white transition hover:bg-indigo-500">
                Masuk
            </button>
        </form>
    </main>
</body>
</html>
