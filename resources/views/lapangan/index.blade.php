<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Lapangan &amp; Area</title>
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
<body class="min-h-screen bg-slate-100 py-8 font-sans text-gray-900 transition-colors duration-300 dark:bg-gray-950 dark:text-gray-100">
    <main class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-5 rounded-2xl bg-gradient-to-r from-indigo-50 via-white to-white p-6 shadow-lg ring-1 ring-white transition-colors duration-300 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900 dark:ring-gray-800 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mb-2 inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-semibold text-indigo-700 shadow-sm dark:bg-gray-800 dark:text-indigo-300">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    Ruang kerja lapangan
                </p>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Modul Lapangan &amp; Area</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Halo, {{ auth()->user()->name }}. Kelola data dan ketersediaan lapangan.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl border border-gray-300 bg-white/80 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:-translate-y-0.5 hover:bg-white hover:shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                        Keluar
                    </button>
                </form>
                <button type="button" data-theme-toggle aria-label="Aktifkan mode malam" title="Aktifkan mode malam" aria-pressed="false" class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white/80 px-3.5 py-2.5 text-sm font-semibold text-gray-700 transition hover:-translate-y-0.5 hover:bg-white hover:shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" /></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="hidden size-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.5 15.5A8.5 8.5 0 018.5 3.5a8.6 8.6 0 1012 12Z" /></svg>
                    <span data-theme-label>Mode malam</span>
                </button>
                <a href="{{ route('lapangan.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-lg dark:shadow-indigo-950">
                    <span aria-hidden="true">+</span>
                    Tambah Lapangan
                </a>
            </div>
        </header>

        @if (session('success'))
            <div id="success-alert" class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300" role="status">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" id="dismiss-alert" class="rounded-lg p-1 text-emerald-700 transition hover:bg-emerald-100 dark:text-emerald-300 dark:hover:bg-emerald-900" aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-3" aria-label="Ringkasan lapangan">
            <button type="button" data-status-card="" aria-pressed="true" class="status-card group rounded-2xl border border-white bg-white p-5 text-left shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:bg-gray-800">
                <span class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total lapangan</span>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:scale-110 dark:bg-indigo-950 dark:text-indigo-300" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5.25h18v13.5H3zM7.5 5.25v13.5m9-13.5v13.5M3 12h18" /></svg>
                    </span>
                </span>
                <span class="mt-3 block text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $summary['total'] }}</span>
                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Klik untuk melihat semua data</span>
            </button>

            <button type="button" data-status-card="baik" aria-pressed="false" class="status-card group rounded-2xl border border-white bg-white p-5 text-left shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-emerald-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:bg-gray-800">
                <span class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Kondisi baik</span>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:scale-110 dark:bg-emerald-950 dark:text-emerald-300" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                    </span>
                </span>
                <span class="mt-3 block text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $summary['available'] }}</span>
                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Siap digunakan</span>
            </button>

            <button type="button" data-status-card="perbaikan" aria-pressed="false" class="status-card group rounded-2xl border border-white bg-white p-5 text-left shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-amber-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:bg-gray-800">
                <span class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Perlu perbaikan</span>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition group-hover:scale-110 dark:bg-amber-950 dark:text-amber-300" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM10.3 4.8 2.9 17.6a1.8 1.8 0 001.56 2.7h15.08a1.8 1.8 0 001.56-2.7L13.7 4.8a1.96 1.96 0 00-3.4 0Z" /></svg>
                    </span>
                </span>
                <span class="mt-3 block text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $summary['maintenance'] }}</span>
                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Klik untuk memfilter</span>
            </button>
        </section>

        @if ($lapangans->isEmpty())
            <section class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-indigo-100 bg-indigo-50/70 p-5 dark:border-indigo-900 dark:bg-indigo-950/50 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold text-indigo-950 dark:text-indigo-100">Mulai dengan lapangan pertama Anda</h2>
                    <p class="mt-1 text-sm text-indigo-800/80 dark:text-indigo-200/80">Tambahkan detail dan statusnya agar ketersediaan mudah dipantau.</p>
                </div>
                <a href="{{ route('lapangan.create') }}" class="shrink-0 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 dark:text-indigo-300">Tambah data pertama</a>
            </section>
        @endif

        <section class="overflow-hidden rounded-2xl bg-white shadow-lg transition-colors duration-300 dark:bg-gray-900 dark:shadow-black/20" aria-labelledby="daftar-lapangan">
            <div class="border-b border-gray-100 p-6 dark:border-gray-800">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 id="daftar-lapangan" class="text-lg font-bold text-gray-900 dark:text-white">Daftar Lapangan</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Menampilkan <span id="lapangan-count" class="font-semibold text-gray-700 dark:text-gray-200">{{ $summary['total'] }}</span> dari {{ $summary['total'] }} lapangan</p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <label class="sr-only" for="lapangan-search">Cari lapangan</label>
                            <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m20 20-4-4" /></svg>
                            <input id="lapangan-search" type="search" placeholder="Cari nama, permukaan, ukuran..."
                                class="w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-900 outline-none placeholder:text-gray-400 transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:ring-indigo-900 sm:w-72">
                        </div>
                        <label class="sr-only" for="status-filter">Filter status</label>
                        <select id="status-filter" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:focus:ring-indigo-900">
                            <option value="">Semua status</option>
                            <option value="baik">Kondisi baik</option>
                            <option value="perbaikan">Perlu perbaikan</option>
                        </select>
                        <button type="button" id="clear-filters" class="hidden rounded-xl px-3 py-2.5 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-50 dark:text-indigo-300 dark:hover:bg-gray-800">Bersihkan</button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left">
                    <thead class="bg-gray-50 dark:bg-gray-800/70">
                        <tr class="text-xs font-semibold text-gray-400 uppercase">
                            <th scope="col" class="px-6 py-4">No</th>
                            <th scope="col" class="px-6 py-4">Nama Lapangan</th>
                            <th scope="col" class="px-6 py-4">Jenis Permukaan</th>
                            <th scope="col" class="px-6 py-4">Ukuran</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="lapangan-rows" class="divide-y divide-gray-100 text-sm dark:divide-gray-800">
                        @forelse ($lapangans as $index => $item)
                            <tr class="lapangan-row transition hover:bg-gray-50 dark:hover:bg-gray-800/60"
                                data-search="{{ strtolower($item->nama_lapangan.' '.$item->jenis_permukaan.' '.$item->ukuran.' '.$item->status_lapangan) }}"
                                data-status="{{ strtolower($item->status_lapangan) }}">
                                <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">{{ $item->nama_lapangan }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">{{ $item->jenis_permukaan }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $item->ukuran }}</td>
                                <td class="px-6 py-4">
                                    @if ($item->status_lapangan === 'Baik')
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Baik</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-950 dark:text-amber-300">{{ $item->status_lapangan }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('lapangan.edit', $item->id_lapangan) }}" class="rounded-full bg-sky-50 px-3.5 py-1.5 text-xs font-semibold text-sky-700 transition hover:-translate-y-0.5 hover:bg-sky-100 hover:shadow-sm dark:bg-sky-950 dark:text-sky-300 dark:hover:bg-sky-900">Edit</a>
                                        <button type="button" class="delete-lapangan rounded-full bg-rose-50 px-3.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:-translate-y-0.5 hover:bg-rose-100 hover:shadow-sm dark:bg-rose-950 dark:text-rose-300 dark:hover:bg-rose-900"
                                            data-delete-url="{{ route('lapangan.destroy', $item->id_lapangan) }}"
                                            data-lapangan-name="{{ $item->nama_lapangan }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-state">
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada data lapangan. Gunakan tombol tambah untuk memulai.</td>
                            </tr>
                        @endforelse
                        @if ($lapangans->isNotEmpty())
                            <tr id="no-results" class="hidden">
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">Tidak ada lapangan yang cocok dengan pencarian.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <dialog id="delete-dialog" aria-labelledby="delete-dialog-title" class="w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-100 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-slate-900/30 backdrop:backdrop-blur-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
        <div class="p-6 sm:p-7">
            <div class="flex size-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0-.9 13.1A2 2 0 0116.1 21H7.9a2 2 0 01-2-1.9L5 6m4 0V4a1 1 0 011-1h4a1 1 0 011 1v2m-5 4v7m4-7v7" /></svg>
            </div>
            <h2 id="delete-dialog-title" class="mt-4 text-lg font-bold">Hapus lapangan?</h2>
            <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-400">Data <strong id="delete-lapangan-name" class="font-semibold text-gray-800 dark:text-gray-100"></strong> akan dihapus dan tindakan ini tidak dapat dibatalkan.</p>
            <form id="delete-form" method="POST" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" id="cancel-delete" class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Batal</button>
                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">Ya, hapus</button>
            </form>
        </div>
    </dialog>

    <script>
        const searchInput = document.getElementById('lapangan-search');
        const statusFilter = document.getElementById('status-filter');
        const rows = [...document.querySelectorAll('.lapangan-row')];
        const count = document.getElementById('lapangan-count');
        const noResults = document.getElementById('no-results');
        const statusCards = [...document.querySelectorAll('.status-card')];
        const clearFilters = document.getElementById('clear-filters');

        function filterLapangan() {
            const query = searchInput.value.trim().toLocaleLowerCase();
            const status = statusFilter.value;
            let visible = 0;

            rows.forEach((row) => {
                const matches = row.dataset.search.includes(query)
                    && (!status || row.dataset.status === status);
                row.classList.toggle('hidden', !matches);
                if (matches) visible += 1;
            });

            count.textContent = visible;
            noResults?.classList.toggle('hidden', visible > 0);
            clearFilters.classList.toggle('hidden', !query && !status);
            statusCards.forEach((card) => {
                card.setAttribute('aria-pressed', String(card.dataset.statusCard === status));
                card.classList.toggle('ring-2', card.dataset.statusCard === status);
                card.classList.toggle('ring-indigo-200', card.dataset.statusCard === status);
                card.classList.toggle('border-indigo-200', card.dataset.statusCard === status);
            });
        }

        searchInput.addEventListener('input', filterLapangan);
        statusFilter.addEventListener('change', filterLapangan);
        statusCards.forEach((card) => {
            card.addEventListener('click', () => {
                statusFilter.value = card.dataset.statusCard;
                filterLapangan();
            });
        });
        clearFilters.addEventListener('click', () => {
            searchInput.value = '';
            statusFilter.value = '';
            filterLapangan();
            searchInput.focus();
        });

        const deleteDialog = document.getElementById('delete-dialog');
        const deleteForm = document.getElementById('delete-form');
        const deleteName = document.getElementById('delete-lapangan-name');
        const cancelDelete = document.getElementById('cancel-delete');

        document.querySelectorAll('.delete-lapangan').forEach((button) => {
            button.addEventListener('click', () => {
                deleteForm.action = button.dataset.deleteUrl;
                deleteName.textContent = button.dataset.lapanganName;
                deleteDialog.showModal();
                cancelDelete.focus();
            });
        });

        cancelDelete.addEventListener('click', () => deleteDialog.close());
        deleteDialog.addEventListener('click', (event) => {
            if (event.target === deleteDialog) deleteDialog.close();
        });

        document.getElementById('dismiss-alert')?.addEventListener('click', () => {
            document.getElementById('success-alert').remove();
        });
    </script>
</body>
</html>
