@extends('layouts.app')

@section('title', 'Pelanggan')
@section('heading', 'Modul Pelanggan')
@section('subtitle', 'Kelola data dan keanggotaan pelanggan.')

@section('header-actions')
    <button type="button" onclick="document.getElementById('dialogTambah').showModal()"
        class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:bg-indigo-500 active:translate-y-0 sm:flex-none">
        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
        </svg>
        Tambah Pelanggan
    </button>
@endsection

@section('content')
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl transition-colors duration-300 dark:border-gray-800 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
            <div class="mb-4">
                <h2 class="text-lg font-bold">Daftar Pelanggan</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Total: {{ $totalPelanggan }} pelanggan terdaftar ({{ $ringkasan['aktif'] ?? 0 }} aktif, {{ $ringkasan['tidak_aktif'] ?? 0 }} tidak aktif).
                </p>
            </div>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <nav aria-label="Filter level member" class="flex flex-wrap items-center gap-2">
                    <span class="mr-1 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Level Member</span>
                    <a href="{{ route('pelanggan.index', array_filter(['cari' => request('cari'), 'status' => request('status')], fn ($value) => $value !== null && $value !== '')) }}"
                        class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition {{ ! request('level_member') ? 'border-indigo-500/30 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400' : 'border-gray-300 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        Semua
                    </a>

                    @foreach (\App\Models\Pelanggan::LEVEL as $level)
                        <a href="{{ route('pelanggan.index', array_merge(array_filter(['cari' => request('cari'), 'status' => request('status')], fn ($value) => $value !== null && $value !== ''), ['level_member' => $level])) }}"
                            class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition {{ request('level_member') === $level ? 'border-indigo-500/30 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400' : 'border-gray-300 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                            {{ $level }}
                        </a>
                    @endforeach
                </nav>

                <form action="{{ route('pelanggan.index') }}" method="GET"
                    class="flex flex-wrap items-center gap-2 lg:flex-nowrap lg:justify-end">
                    @if (request()->filled('level_member'))
                        <input type="hidden" name="level_member" value="{{ request('level_member') }}">
                    @endif

                    <label class="min-w-0 flex-1 lg:flex-none">
                        <span class="sr-only">Cari pelanggan</span>
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari pelanggan..."
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-800 dark:bg-gray-950 dark:text-white lg:w-48">
                    </label>

                    <div id="statusFilter" class="relative">
                        <input type="hidden" name="status" id="statusValue" value="{{ request('status') }}">
                        <button type="button" id="statusMenuButton" aria-haspopup="listbox" aria-expanded="false" aria-controls="statusMenu"
                            class="flex min-w-32 items-center justify-between gap-3 rounded-xl border border-gray-300 bg-gray-50 px-3 py-2 text-left text-sm text-gray-900 shadow-sm outline-none transition dark:border-gray-800 dark:bg-gray-950 dark:text-white">
                            <span id="statusMenuLabel">{{ request('status') ?: 'Semua Status' }}</span>
                        </button>

                        <div id="statusMenu" role="listbox" aria-label="Filter status"
                            class="absolute right-0 top-full z-30 mt-2 hidden w-48 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-xl dark:border-gray-700 dark:bg-gray-900">
                            @foreach (['' => 'Semua Status', 'Aktif' => 'Aktif', 'Tidak Aktif' => 'Tidak Aktif'] as $value => $label)
                                <button type="button" role="option" data-status-option="{{ $value }}" data-status-label="{{ $label }}"
                                    class="block w-full px-4 py-2.5 text-left text-sm transition hover:bg-gray-100 dark:hover:bg-gray-800">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-500">
                        Cari
                    </button>

                    @if (request()->hasAny(['cari', 'status', 'level_member']))
                        <a href="{{ route('pelanggan.index') }}"
                            class="px-2 py-2 text-xs font-medium text-gray-500 transition hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-190 border-collapse text-left">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400">
                        <th class="px-5 py-4 font-semibold sm:px-6">No</th>
                        <th class="px-5 py-4 font-semibold sm:px-6">Nama Pelanggan</th>
                        <th class="px-5 py-4 font-semibold sm:px-6">Kontak</th>
                        <th class="px-5 py-4 font-semibold sm:px-6">Level Member</th>
                        <th class="px-5 py-4 font-semibold sm:px-6">Status</th>
                        <th class="px-5 py-4 text-center font-semibold sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    @forelse ($pelanggans as $data)
                        <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/60">
                            <td class="px-5 py-4 font-medium text-gray-500 dark:text-gray-400">{{ $pelanggans->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-4 font-semibold sm:px-6">{{ $data->nama }}</td>
                            <td class="px-5 py-4 text-gray-600 dark:text-gray-300 sm:px-6">
                                {{ $data->telepon }}
                                <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $data->email ?: '-' }}</span>
                            </td>
                            <td class="px-5 py-4 text-gray-600 dark:text-gray-300 sm:px-6">
                                <span class="rounded-full border px-3 py-1 text-xs font-semibold">{{ $data->level_member }}</span>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <form action="{{ route('pelanggan.toggleStatus', $data->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="rounded-full border px-3 py-1 text-xs font-semibold shadow-sm transition {{ $data->status === 'Aktif' ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-600' : 'border-amber-500/20 bg-amber-500/10 text-amber-600' }}">
                                        {{ $data->status }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" data-edit
                                        data-id="{{ $data->id }}"
                                        data-nama="{{ $data->nama }}"
                                        data-telepon="{{ $data->telepon }}"
                                        data-email="{{ $data->email }}"
                                        data-level="{{ $data->level_member }}"
                                        class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-600">
                                        Edit
                                    </button>

                                    <form action="{{ route('pelanggan.destroy', $data->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-1.5 text-xs font-semibold text-rose-600">
                                            Hapus
                                        </button>
                                    </form>

                                    <a href="{{ route('pelanggan.show', $data->id) }}"
                                        class="rounded-xl border border-gray-400/30 bg-gray-500/10 px-3.5 py-1.5 text-xs font-semibold text-gray-600 dark:text-gray-300">
                                        Profil
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                Data pelanggan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">{{ $pelanggans->links() }}</div>
    </section>

    <dialog id="dialogTambah"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <div class="flex items-start justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Tambah Pelanggan</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Masukkan informasi pelanggan baru.</p>
            </div>
            <button type="button" class="rounded-lg bg-gray-200 px-2 py-1 text-xl dark:bg-gray-800" onclick="this.closest('dialog').close()">&times;</button>
        </div>

        <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-5 p-6">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium">Nama Lengkap
                    <input type="text" name="nama" required placeholder="Masukkan nama"
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Nomor Telepon
                    <input type="text" name="telepon" required placeholder="0812xxxxxxxx"
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Email
                    <input type="email" name="email" placeholder="nama@gmail.com"
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Level Member
                    <select name="level_member" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        @foreach (\App\Models\Pelanggan::LEVEL as $level)
                            <option value="{{ $level }}">{{ $level }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="this.closest('dialog').close()" class="text-sm font-medium text-gray-500">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Data</button>
            </div>
        </form>
    </dialog>

    <dialog id="dialogEdit"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <div class="flex items-start justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Edit Pelanggan</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui informasi pelanggan.</p>
            </div>
            <button type="button" class="rounded-lg bg-gray-200 px-2 py-1 text-xl dark:bg-gray-800" onclick="this.closest('dialog').close()">&times;</button>
        </div>

        <form id="formEdit" method="POST" class="space-y-5 p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium">Nama Lengkap
                    <input type="text" name="nama" id="editNama" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Nomor Telepon
                    <input type="text" name="telepon" id="editTelepon" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Email
                    <input type="email" name="email" id="editEmail"
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Level Member
                    <select name="level_member" id="editLevel" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        @foreach (\App\Models\Pelanggan::LEVEL as $level)
                            <option value="{{ $level }}">{{ $level }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="this.closest('dialog').close()" class="text-sm font-medium text-gray-500">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <script>
        const statusFilter = document.getElementById('statusFilter');
        const statusMenuButton = document.getElementById('statusMenuButton');
        const statusMenu = document.getElementById('statusMenu');
        const statusMenuLabel = document.getElementById('statusMenuLabel');
        const statusValue = document.getElementById('statusValue');

        statusMenuButton.addEventListener('click', () => {
            statusMenu.classList.toggle('hidden');
        });

        statusMenu.querySelectorAll('[data-status-option]').forEach((option) => {
            option.addEventListener('click', () => {
                statusValue.value = option.dataset.statusOption;
                statusMenuLabel.textContent = option.dataset.statusLabel;
                statusMenu.classList.add('hidden');
            });
        });

        document.addEventListener('click', (event) => {
            if (! statusFilter.contains(event.target)) {
                statusMenu.classList.add('hidden');
            }
        });

        document.querySelectorAll('[data-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('editNama').value = button.dataset.nama;
                document.getElementById('editTelepon').value = button.dataset.telepon;
                document.getElementById('editEmail').value = button.dataset.email || '';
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
@endsection
