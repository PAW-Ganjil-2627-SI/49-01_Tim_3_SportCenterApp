@extends('layouts.app')

@section('title', 'Lapangan')
@section('heading', 'Modul Lapangan')
@section('subtitle', 'Kelola fasilitas dan kondisi lapangan.')

@section('header-actions')
    <button type="button" onclick="dialogTambah.showModal()"
        class="flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30">
        Tambah Lapangan
    </button>
@endsection

@section('content')
    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        @foreach (['total' => 'Total', 'baik' => 'Baik', 'perbaikan' => 'Perbaikan'] as $key => $label)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xl dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold">{{ $ringkasan[$key] }}</p>
            </div>
        @endforeach
    </div>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800">
            <h2 class="text-lg font-bold">Daftar Lapangan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-800/50">
                        <th class="px-5 py-4">Nama</th>
                        <th>Permukaan</th>
                        <th>Ukuran</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lapangan as $item)
                        <tr class="border-b border-gray-200 dark:border-gray-800">
                            <td class="px-5 py-4 font-semibold">{{ $item->nama_lapangan }}</td>
                            <td>{{ $item->jenis_permukaan }}</td>
                            <td>{{ $item->ukuran ?: '-' }}</td>
                            <td>{{ $item->status_lapangan }}</td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" data-edit
                                    data-id="{{ $item->id_lapangan }}"
                                    data-nama="{{ $item->nama_lapangan }}"
                                    data-permukaan="{{ $item->jenis_permukaan }}"
                                    data-ukuran="{{ $item->ukuran }}"
                                    data-status="{{ $item->status_lapangan }}"
                                    class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-600">
                                    Edit
                                </button>
                                <form class="inline" method="POST" action="{{ route('lapangan.destroy', $item) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="ml-2 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-1.5 text-xs font-semibold text-rose-600">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">Data lapangan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">{{ $lapangan->links() }}</div>
    </section>

    <dialog id="dialogTambah"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Tambah Lapangan</h2>
                <p class="text-sm text-gray-500">Masukkan informasi lapangan baru.</p>
            </div>
            <button type="button" onclick="dialogTambah.close()" class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
        </div>
        <form method="POST" action="{{ route('lapangan.store') }}" enctype="multipart/form-data" class="space-y-5 p-6">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium">Nama Lapangan
                    <input name="nama_lapangan" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Jenis Permukaan
                    <input name="jenis_permukaan" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Ukuran
                    <input name="ukuran" class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Status
                    <select name="status_lapangan" class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        @foreach (App\Models\Lapangan::STATUS as $status)
                            <option>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-medium sm:col-span-2">Gambar
                    <input type="file" name="gambar" accept="image/*" class="mt-1.5 w-full">
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="dialogTambah.close()" class="px-4 py-2 text-sm">Batal</button>
                <button class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Data</button>
            </div>
        </form>
    </dialog>

    <dialog id="dialogEdit"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Edit Lapangan</h2>
                <p class="text-sm text-gray-500">Perbarui informasi lapangan.</p>
            </div>
            <button type="button" onclick="dialogEdit.close()" class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
        </div>
        <form id="formEditLapangan" method="POST" enctype="multipart/form-data" class="space-y-5 p-6">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium">Nama Lapangan
                    <input id="editNama" name="nama_lapangan" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Jenis Permukaan
                    <input id="editPermukaan" name="jenis_permukaan" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Ukuran
                    <input id="editUkuran" name="ukuran" class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Status
                    <select id="editStatus" name="status_lapangan" class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        @foreach (App\Models\Lapangan::STATUS as $status)
                            <option>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-medium sm:col-span-2">Gambar Baru
                    <input type="file" name="gambar" accept="image/*" class="mt-1.5 w-full">
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="dialogEdit.close()" class="px-4 py-2 text-sm">Batal</button>
                <button class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <script>
        document.querySelectorAll('[data-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('editNama').value = button.dataset.nama;
                document.getElementById('editPermukaan').value = button.dataset.permukaan;
                document.getElementById('editUkuran').value = button.dataset.ukuran || '';
                document.getElementById('editStatus').value = button.dataset.status;
                document.getElementById('formEditLapangan').action = "{{ url('/lapangan') }}/" + button.dataset.id;
                dialogEdit.showModal();
            });
        });

        document.querySelectorAll('dialog').forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        });
    </script>
@endsection
