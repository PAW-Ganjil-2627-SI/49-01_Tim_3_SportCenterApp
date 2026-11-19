<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lapangan - Sistem Lapangan &amp; Area</title>
    <script>
        try {
            if (localStorage.getItem('venue-theme') === 'night') {
                document.documentElement.classList.add('dark');
            }
        } catch (error) {
            console.warn('Preferensi tema tidak dapat dibaca.', error);
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4 font-sans text-gray-900 transition-colors duration-300 dark:bg-gray-950 dark:text-gray-100">
    <main class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-lg transition-colors duration-300 dark:bg-gray-900 dark:shadow-black/20 sm:p-8">
        <div class="mb-6 flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Tambah Lapangan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Masukkan informasi detail data lapangan baru.</p>
            </div>
            <button type="button" data-theme-toggle aria-label="Aktifkan mode malam" title="Aktifkan mode malam" aria-pressed="false" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="hidden size-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.5 15.5A8.5 8.5 0 018.5 3.5a8.6 8.6 0 1012 12Z" /></svg>
                <span data-theme-label>Mode malam</span>
            </button>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-300" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lapangan.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="nama_lapangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lapangan</label>
                <input id="nama_lapangan" type="text" name="nama_lapangan" value="{{ old('nama_lapangan') }}" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:ring-indigo-900" placeholder="Contoh: Lapangan Futsal A">
                @error('nama_lapangan')
                    <p class="mt-1.5 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="jenis_permukaan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Permukaan</label>
                <input id="jenis_permukaan" type="text" name="jenis_permukaan" value="{{ old('jenis_permukaan') }}" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:ring-indigo-900" placeholder="Contoh: Rumput sintetis">
                @error('jenis_permukaan')
                    <p class="mt-1.5 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="ukuran" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Ukuran</label>
                <input id="ukuran" type="text" name="ukuran" value="{{ old('ukuran') }}" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:ring-indigo-900" placeholder="Contoh: 25 x 15 meter">
                @error('ukuran')
                    <p class="mt-1.5 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="status_lapangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Status Lapangan</label>
                <select id="status_lapangan" name="status_lapangan" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:focus:ring-indigo-900">
                    <option value="Baik" @selected(old('status_lapangan') === 'Baik')>Baik</option>
                    <option value="Perbaikan" @selected(old('status_lapangan') === 'Perbaikan')>Perbaikan</option>
                </select>
                @error('status_lapangan')
                    <p class="mt-1.5 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center justify-between gap-3 pt-2">
                <a href="{{ route('lapangan.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Batal</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Simpan Data</button>
            </div>
        </form>
    </main>
</body>
</html>
