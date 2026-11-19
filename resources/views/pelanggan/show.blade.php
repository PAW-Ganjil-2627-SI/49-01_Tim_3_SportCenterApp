<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Profil Pelanggan</title>
</head>
<body class="min-h-screen bg-gray-100 p-4 font-sans text-gray-900 transition-colors duration-300 dark:bg-gray-950 dark:text-gray-100 sm:p-8">
    <main class="mx-auto max-w-5xl">
        <header class="mb-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:flex-row sm:items-center sm:p-6">
            <div>
                <h1 class="text-2xl font-bold tracking-wide">Modul Pelanggan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Detail informasi dan keanggotaan pelanggan.</p>
            </div>
            <div class="flex w-full items-center gap-3 sm:w-auto">
                <a href="{{ route('pelanggan.index') }}" class="flex-1 rounded-xl border border-gray-300 px-4 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800 sm:flex-none">Kembali ke Daftar</a>
            </div>
        </header>

        @if (!$pelanggan)
            <section class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-xl dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-lg font-semibold">Belum ada data pelanggan</h2>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Silakan tambahkan data terlebih dahulu dari daftar pelanggan.</p>
                <a href="{{ route('pelanggan.index') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:bg-indigo-500">Buka Daftar Pelanggan</a>
            </section>
        @else
            <section class="mb-6 flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-lg transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:flex-row sm:items-center sm:justify-between">
                <label for="pilihPelanggan" class="flex flex-col gap-2 text-sm font-medium text-gray-700 dark:text-gray-300 sm:flex-row sm:items-center">
                    Pilih Pelanggan
                    <select id="pilihPelanggan" class="w-full cursor-pointer rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white sm:w-auto sm:min-w-48" onchange="if (this.value) window.location.href = this.value;">
                        @foreach ($semuaPelanggan as $data)
                            <option value="{{ route('pelanggan.show', $data->id) }}" {{ $data->id == $pelanggan->id ? 'selected' : '' }}>{{ $data->nama }} ({{ $data->level_member }})</option>
                        @endforeach
                    </select>
                </label>
                <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-center text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ $pelanggan->status }}</span>
            </section>

            <div class="mx-auto grid max-w-2xl gap-6">
                <section class="rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-2xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:p-8">
                    <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-indigo-500/10 text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ strtoupper(substr($pelanggan->nama, 0, 1)) }}</div>
                    <h2 class="text-2xl font-bold tracking-wide">{{ $pelanggan->nama }}</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $pelanggan->email ?: '-' }}</p>
                    <div class="mt-4">
                        @if ($pelanggan->level_member == 'VIP')
                            <span class="rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-xs font-semibold text-violet-600 dark:text-violet-400">VIP Member</span>
                        @elseif ($pelanggan->level_member == 'Gold')
                            <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-600 dark:text-amber-400">Gold Member</span>
                        @else
                            <span class="rounded-full border border-gray-400/30 bg-gray-500/10 px-3 py-1 text-xs font-semibold text-gray-600 dark:border-gray-500/30 dark:text-gray-300">Basic Member</span>
                        @endif
                    </div>

                    <dl class="mt-7 divide-y divide-gray-200 border-t border-gray-200 text-left text-sm dark:divide-gray-800 dark:border-gray-800">
                        <div class="flex justify-between gap-4 py-4"><dt class="text-gray-500 dark:text-gray-400">ID Pelanggan</dt><dd class="font-medium">#{{ $pelanggan->id }}</dd></div>
                        <div class="flex justify-between gap-4 py-4"><dt class="text-gray-500 dark:text-gray-400">Nomor Telepon</dt><dd class="text-right font-medium">{{ $pelanggan->telepon }}</dd></div>
                        <div class="flex justify-between gap-4 py-4"><dt class="text-gray-500 dark:text-gray-400">Email</dt><dd class="max-w-64 break-all text-right font-medium">{{ $pelanggan->email ?: '-' }}</dd></div>
                        <div class="flex justify-between gap-4 py-4"><dt class="text-gray-500 dark:text-gray-400">Level Keanggotaan</dt><dd class="font-medium">{{ $pelanggan->level_member }}</dd></div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:p-8">
                    <h3 class="text-lg font-bold tracking-wide">Hak &amp; Benefit Member</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Keuntungan aktif untuk level <strong class="text-gray-800 dark:text-gray-200">{{ $pelanggan->level_member }}</strong>.</p>
                    @if ($pelanggan->level_member == 'VIP')
                        <ul class="mt-5 space-y-3 text-sm text-gray-600 dark:text-gray-300"><li class="flex items-center gap-3"><span class="text-emerald-500">&check;</span>Potongan harga sewa 25%</li><li class="flex items-center gap-3"><span class="text-emerald-500">&check;</span>Gratis sewa alat olahraga</li><li class="flex items-center gap-3"><span class="text-emerald-500">&check;</span>Booking prioritas 24/7</li></ul>
                    @elseif ($pelanggan->level_member == 'Gold')
                        <ul class="mt-5 space-y-3 text-sm text-gray-600 dark:text-gray-300"><li class="flex items-center gap-3"><span class="text-emerald-500">&check;</span>Potongan harga sewa 15%</li><li class="flex items-center gap-3"><span class="text-emerald-500">&check;</span>Diskon 10% sewa alat</li><li class="flex items-center gap-3"><span class="text-emerald-500">&check;</span>Booking prioritas weekend</li></ul>
                    @else
                        <ul class="mt-5 space-y-3 text-sm text-gray-600 dark:text-gray-300"><li class="flex items-center gap-3"><span class="text-gray-400">&bull;</span>Akses booking standar</li><li class="flex items-center gap-3"><span class="text-gray-400">&bull;</span>Harga sewa normal</li><li class="flex items-center gap-3"><span class="text-gray-400">&bull;</span>Diskon 5% perlengkapan</li></ul>
                    @endif
                </section>
            </div>
        @endif
    </main>

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
