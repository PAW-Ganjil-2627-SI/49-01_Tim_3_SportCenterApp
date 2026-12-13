<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelatih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-[#f3f4f6] dark:bg-[#090d16] text-gray-800 dark:text-gray-200 min-h-screen py-12 px-4 transition-colors duration-300 font-sans">

    <div class="max-w-5xl mx-auto space-y-6">
        
        <!-- Header Card -->
        <div class="bg-white dark:bg-[#131926] rounded-2xl p-6 sm:p-8 shadow-lg shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-800/80 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Modul Pelatih</h1>
                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-indigo-50 text-indigo-600 dark:bg-indigo-950/80 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800/50">
                        Active System
                    </span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola data nomor dan status lisensi pelatih.</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Tombol Toggle Dark/Light Mode -->
                <button onclick="toggleTheme()" class="p-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 dark:bg-[#1e2638] dark:hover:bg-[#28324a] text-gray-600 dark:text-yellow-400 transition-colors" title="Ganti Tema">
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </button>

            <div class="flex items-center gap-3">

           

            <!-- Tombol Logout -->
            <form action="/logout" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/50 dark:hover:bg-rose-900/60 text-rose-600 dark:text-rose-400 text-xs font-semibold transition-colors" title="Keluar">
                    Logout
                </button>
            </form>
        </div>

                <!-- Tombol Buka Modal Tambah -->
                <button onclick="openModal('modalCreate')" class="bg-[#5b46f6] hover:bg-[#4a35e0] text-white font-medium text-sm px-5 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition-all flex items-center gap-2">
                    <span class="text-lg leading-none">+</span> Tambah Pelatih
                </button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-[#131926] rounded-2xl shadow-lg shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-800/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800/80 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                            <th class="py-4 px-6">No</th>
                            <th class="py-4 px-6">Nama Pelatih</th>
                            <th class="py-4 px-6">Nomor Lisensi</th>
                            <th class="py-4 px-6 text-center">Status</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm">
                        @forelse($daftar_pelatih as $index => $pelatih)
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-[#182030] transition-colors">
                            <td class="py-4 px-6 text-gray-500 dark:text-gray-400">{{ $index + 1 }}</td>
                            <td class="py-4 px-6 font-semibold text-gray-900 dark:text-white">{{ $pelatih->nama_pelatih }}</td>
                            <td class="py-4 px-6 text-gray-600 dark:text-gray-300">{{ $pelatih->nomor_lisensi }}</td>
                            <td class="py-4 px-6 text-center">
                                @if($pelatih->status_lisensi == 'Aktif')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/50">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/50">
                                        Expired
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Buka Modal Edit -->
                                    <button type="button"
                                        onclick="openEditModal('{{ $pelatih->id }}', '{{ addslashes($pelatih->nama_pelatih) }}', '{{ addslashes($pelatih->nomor_lisensi) }}', '{{ $pelatih->status_lisensi }}')"
                                        class="px-3.5 py-1.5 text-xs font-medium rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 dark:bg-[#1e2638] dark:text-indigo-400 dark:hover:bg-[#28324a] transition-colors">
                                        Edit
                                    </button>
                                    <!-- Tombol Buka Modal Hapus -->
                                    <button type="button"
                                        onclick="openDeleteModal('{{ $pelatih->id }}', '{{ addslashes($pelatih->nama_pelatih) }}')"
                                        class="px-3.5 py-1.5 text-xs font-medium rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/50 transition-colors">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400 dark:text-gray-500">Belum ada data pelatih. Klik "+ Tambah Pelatih" untuk mengisi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= MODAL 1: TAMBAH PELATIH ================= -->
    <div id="modalCreate" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white dark:bg-[#131926] rounded-2xl p-7 shadow-2xl border border-gray-100 dark:border-gray-800">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Tambah Pelatih</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 mb-5">Masukkan informasi detail data lisensi pelatih baru.</p>

            <form action="/store" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nama Pelatih</label>
                    <input type="text" name="nama_pelatih" placeholder="Contoh: Coach Shin Tae-yong" required
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nomor Lisensi</label>
                    <input type="number" name="nomor_lisensi" placeholder="Contoh: 123456" required
    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Status Lisensi</label>
                    <select name="status_lisensi" required
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-indigo-500">
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Expired</option>
                    </select>
                </div>
                <div class="flex items-center justify-end gap-3 pt-4">
                    <button type="button" onclick="closeModal('modalCreate')" class="px-4 py-2.5 text-xs font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#5b46f6] hover:bg-[#4a35e0] text-white font-medium text-xs px-5 py-2.5 rounded-xl shadow-md shadow-indigo-500/20">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL 2: EDIT PELATIH ================= -->
    <div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white dark:bg-[#131926] rounded-2xl p-7 shadow-2xl border border-gray-100 dark:border-gray-800">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Edit Pelatih</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 mb-5">Perbarui informasi detail data lisensi pelatih.</p>

            <form id="formEdit" action="" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nama Pelatih</label>
                    <input type="text" id="edit_nama" name="nama_pelatih" required
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nomor Lisensi</label>
                    <input type="text" id="edit_lisensi" name="nomor_lisensi" required
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Status Lisensi</label>
                    <select id="edit_status" name="status_lisensi" required
                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-gray-50 dark:bg-[#0d111a] border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        <option value="Aktif">Aktif</option>
                        <option value="Expired">Expired</option>
                    </select>
                </div>
                <div class="flex items-center justify-end gap-3 pt-4">
                    <button type="button" onclick="closeModal('modalEdit')" class="px-4 py-2.5 text-xs font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#059669] hover:bg-[#047857] text-white font-medium text-xs px-5 py-2.5 rounded-xl shadow-md shadow-emerald-500/20">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL 3: KONFIRMASI HAPUS ================= -->
    <div id="modalDelete" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm bg-white dark:bg-[#131926] rounded-2xl p-6 shadow-2xl border border-gray-100 dark:border-gray-800 text-center">
            <div class="w-12 h-12 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Hapus Data Pelatih?</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 mb-6">
                Anda yakin ingin menghapus data <span id="delete_nama" class="font-semibold text-gray-800 dark:text-gray-200"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="closeModal('modalDelete')" class="px-4 py-2.5 text-xs font-medium rounded-xl bg-gray-100 hover:bg-gray-200 dark:bg-[#1e2638] dark:hover:bg-[#28324a] text-gray-700 dark:text-gray-300">
                    Batal
                </button>
                <a id="btnConfirmDelete" href="#" class="px-5 py-2.5 text-xs font-medium rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-500/20">
                    Ya, Hapus
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.theme = html.classList.contains('dark') ? 'dark' : 'light';
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEditModal(id, nama, lisensi, status) {
            document.getElementById('formEdit').action = '/update/' + id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_lisensi').value = lisensi;
            document.getElementById('edit_status').value = status;
            openModal('modalEdit');
        }

        function openDeleteModal(id, nama) {
            document.getElementById('delete_nama').textContent = nama;
            document.getElementById('btnConfirmDelete').href = '/delete/' + id;
            openModal('modalDelete');
        }
    </script>
</body>
</html>