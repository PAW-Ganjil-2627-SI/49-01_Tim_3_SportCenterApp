@extends('layouts.app')

@section('title', 'Alat Olahraga')
@section('heading', 'Modul Alat Olahraga')
@section('subtitle', 'Kelola perlengkapan dan tarif sewa.')

@section('header-actions')
    <button type="button" onclick="dialogTambah.showModal()"
        class="rounded-xl bg-indigo-600 px-5 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30">
        Tambah Alat
    </button>
@endsection

@section('content')
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800">
            <h2 class="text-lg font-bold">Daftar Alat Olahraga</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-800/50">
                        <th class="px-5 py-4">Kode</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                        <th>Tarif</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alat as $item)
                        <tr class="border-b border-gray-200 dark:border-gray-800">
                            <td class="px-5 py-4 font-semibold">{{ $item->kode_alat }}</td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->jenis_alat }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>Rp{{ number_format($item->tarif_sewa, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" data-edit
                                    data-id="{{ $item->id }}"
                                    data-kode="{{ $item->kode_alat }}"
                                    data-nama="{{ $item->nama_alat }}"
                                    data-jenis="{{ $item->jenis_alat }}"
                                    data-kondisi="{{ $item->kondisi }}"
                                    data-tarif="{{ $item->tarif_sewa }}"
                                    class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-600">
                                    Edit
                                </button>
                                <form class="inline" method="POST" action="{{ route('alat.destroy', $item) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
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
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                Data alat tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">{{ $alat->links() }}</div>
    </section>

    <dialog id="dialogTambah"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Tambah Alat</h2>
                <p class="text-sm text-gray-500">Masukkan data alat olahraga.</p>
            </div>
            <button type="button" onclick="dialogTambah.close()"
                class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
        </div>
        <form method="POST" action="{{ route('alat.store') }}" class="space-y-5 p-6">
            @csrf
            @include('alat._form')
            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="dialogTambah.close()" class="px-4 py-2">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2 font-medium text-white">Simpan</button>
            </div>
        </form>
    </dialog>

    <dialog id="dialogEdit"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Edit Alat</h2>
                <p class="text-sm text-gray-500">Perbarui data alat olahraga.</p>
            </div>
            <button type="button" onclick="dialogEdit.close()"
                class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
        </div>
        <form id="formEditAlat" method="POST" class="space-y-5 p-6">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium">Kode Alat
                    <input id="editKode" name="kode_alat" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Nama Alat
                    <input id="editNama" name="nama_alat" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Jenis Alat
                    <input id="editJenis" name="jenis_alat" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium">Tarif Sewa
                    <input id="editTarif" type="number" min="0" name="tarif_sewa" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
                <label class="text-sm font-medium sm:col-span-2">Kondisi
                    <select id="editKondisi" name="kondisi"
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        @foreach (App\Models\AlatOlahraga::KONDISI as $value)
                            <option>{{ $value }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="dialogEdit.close()" class="px-4 py-2">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2 font-medium text-white">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <script>
        document.querySelectorAll('[data-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('editKode').value = button.dataset.kode;
                document.getElementById('editNama').value = button.dataset.nama;
                document.getElementById('editJenis').value = button.dataset.jenis;
                document.getElementById('editKondisi').value = button.dataset.kondisi;
                document.getElementById('editTarif').value = button.dataset.tarif;
                document.getElementById('formEditAlat').action = "{{ url('/alat') }}/" + button.dataset.id;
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
