<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sport Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-[#f3f4f6] dark:bg-[#090d16] text-gray-800 dark:text-gray-200 min-h-screen flex items-center justify-center p-4 transition-colors duration-300 font-sans">

    <div class="w-full max-w-md bg-white dark:bg-[#131926] rounded-2xl p-8 shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-800/80 relative">
        
        <button onclick="toggleTheme()" type="button" class="absolute top-6 right-6 p-2 rounded-xl bg-gray-100 hover:bg-gray-200 dark:bg-[#1e2638] text-gray-600 dark:text-yellow-400 transition-colors">
            <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
            <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </button>

        <div class="mb-6">
            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-indigo-50 text-indigo-600 dark:bg-indigo-950/80 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800/50">
                Sport Center System
            </span>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">Buat Akun Baru</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Daftarkan akun admin/staf untuk mengakses sistem.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-xs text-rose-600 dark:text-rose-400 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/register" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Cantik Dian" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Password (Min. 6 Karakter)</label>
                <input type="password" name="password" placeholder="••••••••" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
            </div>

            <button type="submit" class="w-full bg-[#5b46f6] hover:bg-[#4a35e0] text-white font-medium text-sm py-3 rounded-xl shadow-md shadow-indigo-500/20 transition-all">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-xs text-gray-500 dark:text-gray-400 mt-6">
            Sudah punya akun? 
            <a href="/login" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Masuk di sini</a>
        </p>
    </div>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.theme = html.classList.contains('dark') ? 'dark' : 'light';
        }
    </script>
</body>
</html>