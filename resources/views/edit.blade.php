<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelatih</title>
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

        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Edit Pelatih</h2>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 mb-6">Perbarui informasi detail data lisensi pelatih.</p>

        <form action="/update/{{ $pelatih->id }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nama Pelatih</label>
                <input type="text" name="nama_pelatih" value="{{ $pelatih->nama_pelatih }}" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nomor Lisensi</label>
                <input type="text" name="nomor_lisensi" value="{{ $pelatih->nomor_lisensi }}" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Status Lisensi</label>
                <select name="status_lisensi" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-emerald-500 transition-colors">
                    <option value="Aktif" {{ $pelatih->status_lisensi == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ $pelatih->status_lisensi == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="Pending" {{ $pelatih->status_lisensi == 'Pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <div class="flex items-center justify-between pt-4">
                <a href="/" class="text-xs font-medium text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white transition-colors">
                    Kembali
                </a>
                <button type="submit" class="bg-[#059669] hover:bg-[#047857] text-white font-medium text-xs px-6 py-3 rounded-xl shadow-md shadow-emerald-500/20 transition-all">
                    Perbarui Data
                </button>
            </div>
        </form>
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