<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Daftar Pelanggan</title>
</head>
<body class="min-h-screen bg-gray-100 p-4 font-sans text-gray-900 transition-colors duration-300 dark:bg-gray-950 dark:text-gray-100 sm:p-8">
    <main class="mx-auto max-w-5xl">
        <header class="mb-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900 sm:flex-row sm:items-center sm:p-6">
            <div>
                <h1 class="text-2xl font-bold tracking-wide">Modul Pelanggan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola data dan keanggotaan pelanggan.</p>
            </div>
            <div class="flex w-full items-center gap-3 sm:w-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Keluar</button>
                </form>
                <button type="button" onclick="toggleTheme()" class="group flex items-center justify-center rounded-xl bg-gray-200 p-2.5 text-gray-800 shadow-md transition hover:scale-105 active:scale-95 dark:bg-gray-800 dark:text-yellow-400" title="Ubah Tema" aria-label="Ubah tema">
                    <svg class="hidden h-5 w-5 group-hover:rotate-90 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg class="block h-5 w-5 group-hover:-rotate-12 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>
                <button type="button" onclick="document.getElementById('dialogTambah').showModal()" class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:bg-indigo-500 active:translate-y-0 sm:flex-none">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                    Tambah Pelanggan
                </button>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-300 bg-emerald-100 px-4 py-3 text-sm text-emerald-800 shadow-lg dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300" role="status">
                <svg class="h-5 w-5 shrink-0 text-emerald-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <div class="mb-4">
                    <h2 class="text-lg font-bold">Daftar Pelanggan</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Total: {{ $totalPelanggan }} pelanggan terdaftar.</p>
                </div>
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <nav aria-label="Filter level member" class="flex flex-wrap items-center gap-2">
                        <span class="mr-1 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Level Member</span>
                        <a href="{{ route('pelanggan.index', array_filter(['cari' => request('cari'), 'status' => request('status')], fn($value) => $value !== null && $value !== '')) }}" class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition {{ !request('level_member') ? 'border-indigo-500/30 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400' : 'border-gray-300 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800' }}">Semua</a>
                        @foreach (['Basic', 'Gold', 'VIP'] as $level)
                            <a href="{{ route('pelanggan.index', array_merge(array_filter(['cari' => request('cari'), 'status' => request('status')], fn($value) => $value !== null && $value !== ''), ['level_member' => $level])) }}" class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition {{ request('level_member') === $level ? 'border-indigo-500/30 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400' : 'border-gray-300 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800' }}">{{ $level }}</a>
                        @endforeach
                    </nav>
                    <form action="{{ route('pelanggan.index') }}" method="GET" class="flex flex-wrap items-center gap-2 lg:flex-nowrap lg:justify-end">
                        <label class="min-w-0 flex-1 lg:flex-none"><span class="sr-only">Cari pelanggan</span><input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari pelanggan..." class="w-full rounded-xl border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white lg:w-48"></label>
                        <div id="statusFilter" class="relative">
                            <span class="sr-only">Filter status</span>
                            <input type="hidden" name="status" id="statusValue" value="{{ request('status') }}">
                            <button type="button" id="statusMenuButton" aria-haspopup="listbox" aria-expanded="false" aria-controls="statusMenu" class="flex min-w-32 items-center justify-between gap-3 rounded-xl border border-gray-300 bg-gray-50 px-3 py-2 text-left text-sm text-gray-900 shadow-sm outline-none transition hover:bg-gray-100 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white dark:hover:bg-gray-800">
                                <span id="statusMenuLabel">{{ request('status') ?: 'Semua Status' }}</span>
                                <svg class="h-4 w-4 shrink-0 text-gray-500 transition-transform" id="statusMenuChevron" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z" clip-rule="evenodd" /></svg>
                            </button>
                            <div id="statusMenu" role="listbox" aria-label="Filter status" class="absolute right-0 top-full z-30 mt-2 hidden w-48 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-xl dark:border-gray-700 dark:bg-gray-900">
                                @foreach (['' => 'Semua Status', 'Aktif' => 'Aktif', 'Tidak Aktif' => 'Tidak Aktif'] as $value => $label)
                                    <button type="button" role="option" aria-selected="{{ request('status', '') === $value ? 'true' : 'false' }}" data-status-option="{{ $value }}" data-status-label="{{ $label }}" class="block w-full px-4 py-2.5 text-left text-sm transition hover:bg-gray-100 focus:bg-gray-100 focus:outline-none dark:hover:bg-gray-800 dark:focus:bg-gray-800 {{ request('status', '') === $value ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200' }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-500">Cari</button>
                        @if (request()->hasAny(['cari', 'status', 'level_member']))
                            <a href="{{ route('pelanggan.index') }}" class="px-2 py-2 text-xs font-medium text-gray-500 transition hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Reset</a>
                        @endif
                    </form>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-190 border-collapse text-left">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400">
                            <th class="px-5 py-4 font-semibold sm:px-6">No</th><th class="px-5 py-4 font-semibold sm:px-6">Nama Pelanggan</th><th class="px-5 py-4 font-semibold sm:px-6">Kontak</th><th class="px-5 py-4 font-semibold sm:px-6">Level Member</th><th class="px-5 py-4 font-semibold sm:px-6">Status</th><th class="px-5 py-4 text-center font-semibold sm:px-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm dark:divide-gray-800">
                        @forelse ($pelanggans as $data)
                            <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/60">
                                <td class="px-5 py-4 font-medium text-gray-500 dark:text-gray-400">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 font-semibold sm:px-6">{{ $data->nama }}</td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300 sm:px-6">{{ $data->telepon }}<span class="block text-xs text-gray-500 dark:text-gray-400">{{ $data->email }}</span></td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300 sm:px-6">
                                    <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $data->level_member === 'VIP' ? 'border-violet-500/20 bg-violet-500/10 text-violet-600 dark:text-violet-400' : ($data->level_member === 'Gold' ? 'border-amber-500/20 bg-amber-500/10 text-amber-600 dark:text-amber-400' : 'border-gray-400/30 bg-gray-500/10 text-gray-600 dark:border-gray-500/30 dark:text-gray-300') }}">{{ $data->level_member }}</span>
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <form action="{{ route('pelanggan.toggleStatus', $data->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full border px-3 py-1 text-xs font-semibold shadow-sm transition {{ $data->status === 'Aktif' ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'border-amber-500/20 bg-amber-500/10 text-amber-600 dark:text-amber-400' }}">{{ $data->status }}</button>
                                    </form>
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" data-edit data-id="{{ $data->id }}" data-nama="{{ $data->nama }}" data-telepon="{{ $data->telepon }}" data-email="{{ $data->email }}" data-level="{{ $data->level_member }}" class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-600 shadow-sm transition-all duration-200 hover:scale-105 hover:bg-indigo-500 hover:text-white active:scale-95 dark:text-indigo-400">Edit</button>
                                        <form action="{{ route('pelanggan.destroy', $data->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-1.5 text-xs font-semibold text-rose-600 shadow-sm transition-all duration-200 hover:scale-105 hover:bg-rose-500 hover:text-white active:scale-95 dark:text-rose-400">Hapus</button>
                                        </form>
                                        <a href="{{ route('pelanggan.show', $data->id) }}" class="rounded-xl border border-gray-400/30 bg-gray-500/10 px-3.5 py-1.5 text-xs font-semibold text-gray-600 shadow-sm transition-all duration-200 hover:scale-105 hover:bg-gray-500 hover:text-white active:scale-95 dark:border-gray-500/30 dark:text-gray-300">Profil</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">Data pelanggan tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <dialog id="dialogTambah" class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <div class="flex items-start justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div><h2 class="text-xl font-bold">Tambah Pelanggan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Masukkan informasi pelanggan baru.</p></div>
            <button type="button" class="rounded-lg bg-gray-200 px-2 py-1 text-xl text-gray-700 transition hover:bg-gray-300 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
        </div>
        <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-5 p-6">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap<input type="text" name="nama" required placeholder="Masukkan nama" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"></label>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Telepon<input type="text" name="telepon" required placeholder="0812xxxxxxxx" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"></label>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Email<input type="email" name="email" required placeholder="nama@gmail.com" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"></label>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Level Member<select name="level_member" required class="mt-1.5 w-full cursor-pointer rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"><option value="Basic">Basic</option><option value="Gold">Gold</option><option value="VIP">VIP</option></select></label>
            </div>
            <div class="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="this.closest('dialog').close()" class="text-sm font-medium text-gray-500 transition hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:bg-indigo-500">Simpan Data</button>
            </div>
        </form>
    </dialog>

    <dialog id="dialogEdit" class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <div class="flex items-start justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div><h2 class="text-xl font-bold">Edit Pelanggan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui informasi pelanggan.</p></div>
            <button type="button" class="rounded-lg bg-gray-200 px-2 py-1 text-xl text-gray-700 transition hover:bg-gray-300 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
        </div>
        <form id="formEdit" method="POST" class="space-y-5 p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editId">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap<input type="text" name="nama" id="editNama" required class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"></label>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Telepon<input type="text" name="telepon" id="editTelepon" required class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"></label>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Email<input type="email" name="email" id="editEmail" class="mt-1.5 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"></label>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Level Member<select name="level_member" id="editLevel" required class="mt-1.5 w-full cursor-pointer rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white"><option value="Basic">Basic</option><option value="Gold">Gold</option><option value="VIP">VIP</option></select></label>
            </div>
            <div class="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="this.closest('dialog').close()" class="text-sm font-medium text-gray-500 transition hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:bg-indigo-500">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }

        const statusFilter = document.getElementById('statusFilter');
        const statusMenuButton = document.getElementById('statusMenuButton');
        const statusMenu = document.getElementById('statusMenu');
        const statusMenuLabel = document.getElementById('statusMenuLabel');
        const statusMenuChevron = document.getElementById('statusMenuChevron');
        const statusValue = document.getElementById('statusValue');
        const selectedStatusClasses = ['bg-indigo-50', 'font-semibold', 'text-indigo-700', 'dark:bg-indigo-500/10', 'dark:text-indigo-300'];

        function setStatusMenuOpen(isOpen) {
            statusMenu.classList.toggle('hidden', !isOpen);
            statusMenuButton.setAttribute('aria-expanded', String(isOpen));
            statusMenuChevron.classList.toggle('rotate-180', isOpen);
        }

        statusMenuButton.addEventListener('click', () => {
            setStatusMenuOpen(statusMenu.classList.contains('hidden'));
        });

        statusMenu.querySelectorAll('[data-status-option]').forEach((option) => {
            option.addEventListener('click', () => {
                statusValue.value = option.dataset.statusOption;
                statusMenuLabel.textContent = option.dataset.statusLabel;

                statusMenu.querySelectorAll('[data-status-option]').forEach((item) => {
                    const isSelected = item === option;
                    item.setAttribute('aria-selected', String(isSelected));
                    item.classList.remove(...selectedStatusClasses, 'text-gray-700', 'dark:text-gray-200');
                    item.classList.add(...(isSelected ? selectedStatusClasses : ['text-gray-700', 'dark:text-gray-200']));
                });

                setStatusMenuOpen(false);
                statusMenuButton.focus();
            });
        });

        document.addEventListener('click', (event) => {
            if (!statusFilter.contains(event.target)) setStatusMenuOpen(false);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setStatusMenuOpen(false);
        });

        function toggleTheme() {
            const darkMode = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', darkMode ? 'dark' : 'light');
        }

        document.querySelectorAll('[data-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('editId').value = button.dataset.id;
                document.getElementById('editNama').value = button.dataset.nama;
                document.getElementById('editTelepon').value = button.dataset.telepon;
                document.getElementById('editEmail').value = button.dataset.email;
                document.getElementById('editLevel').value = button.dataset.level;
                document.getElementById('formEdit').action = "{{ url('/pelanggan') }}/" + button.dataset.id;
                document.getElementById('dialogEdit').showModal();
            });
        });

        document.querySelectorAll('dialog').forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        });
    </script>
</body>
</html>
