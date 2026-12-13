@extends('layouts.app')

@section('title', 'Pemesanan')
@section('heading', 'Modul Pemesanan')
@section('subtitle', 'Kelola penyewaan lapangan, pelatih, dan alat.')

@section('header-actions')
    <button type="button" onclick="dialogTambah.showModal()"
        class="rounded-xl bg-indigo-600 px-5 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30">
        Tambah Pemesanan
    </button>
@endsection

@section('content')
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-3 border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-lg font-bold">Daftar Pemesanan</h2>
            <form method="GET" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()"
                    class="rounded-xl border border-gray-300 bg-gray-50 px-3 py-2 text-sm dark:border-gray-800 dark:bg-gray-950">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Pemesanan::STATUS as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @if (request()->filled('status'))
                    <a href="{{ route('pemesanan.index') }}" class="text-xs font-medium text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-800/50">
                        <th class="px-5 py-4">Pelanggan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesanan as $item)
                        <tr class="border-b border-gray-200 dark:border-gray-800">
                            <td class="px-5 py-4 font-semibold">{{ $item->pelanggan->nama }}</td>
                            <td>{{ $item->lapangan->nama_lapangan }}</td>
                            <td>{{ $item->tanggal->format('d/m/Y') }} {{ substr($item->jam_mulai, 0, 5) }}</td>
                            <td>{{ $item->status }}</td>
                            <td>Rp{{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('pemesanan.show', $item) }}" class="mr-2 text-gray-600">Detail</a>
                                <button type="button" data-edit
                                    data-id="{{ $item->id }}"
                                    data-status="{{ $item->status }}"
                                    data-catatan="{{ $item->catatan }}"
                                    class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-600">
                                    Status
                                </button>
                                <form class="inline" method="POST" action="{{ route('pemesanan.destroy', $item) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?')">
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
                                Data pemesanan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">{{ $pemesanan->links() }}</div>
    </section>

    <dialog id="dialogTambah"
        class="fixed left-1/2 top-1/2 m-0 max-h-[90vh] w-11/12 max-w-3xl -translate-x-1/2 -translate-y-1/2 overflow-y-auto rounded-2xl border border-gray-200 bg-white p-0 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Tambah Pemesanan</h2>
                <p class="text-sm text-gray-500">Masukkan data penyewaan.</p>
            </div>
            <button type="button" onclick="dialogTambah.close()"
                class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
        </div>

        <form method="POST" action="{{ route('pemesanan.store') }}" class="space-y-5 p-6">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium">Pelanggan
                    <select name="pelanggan_id" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        <option value="">Pilih pelanggan</option>
                        @foreach ($pelanggan ?? [] as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="text-sm font-medium">Lapangan
                    <select name="id_lapangan" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        <option value="">Pilih lapangan</option>
                        @foreach ($lapangan ?? [] as $item)
                            <option value="{{ $item->id_lapangan }}">{{ $item->nama_lapangan }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="text-sm font-medium">Tanggal
                    <input type="date" name="tanggal" min="{{ now()->format('Y-m-d') }}" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>

                <label class="text-sm font-medium">Pelatih
                    <select name="pelatih_id"
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                        <option value="">Tanpa pelatih</option>
                        @foreach ($pelatih ?? [] as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_pelatih }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="text-sm font-medium">Jam Mulai
                    <input type="time" name="jam_mulai" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>

                <label class="text-sm font-medium">Jam Selesai
                    <input type="time" name="jam_selesai" required
                        class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                </label>
            </div>

            <label class="block text-sm font-medium">Status
                <select name="status"
                    class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                    @foreach (App\Models\Pemesanan::STATUS as $value)
                        <option>{{ $value }}</option>
                    @endforeach
                </select>
            </label>

            <div>
                <label class="text-sm font-medium">Alat (jumlah)</label>
                <div class="mt-2 grid gap-2 sm:grid-cols-2">
                    @foreach ($alat ?? [] as $item)
                        <label class="flex items-center justify-between rounded-xl border border-gray-200 p-3 dark:border-gray-800">
                            <span>{{ $item->nama_alat }}</span>
                            <input type="number" min="0" name="alat[{{ $item->id }}]" value="0"
                                class="w-20 rounded-lg border border-gray-300 px-2 py-1 dark:border-gray-700 dark:bg-gray-900">
                        </label>
                    @endforeach
                </div>
            </div>

            <label class="block text-sm font-medium">Catatan
                <textarea name="catatan"
                    class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950"></textarea>
            </label>

            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="dialogTambah.close()" class="px-4 py-2">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Data</button>
            </div>
        </form>
    </dialog>

    <dialog id="dialogEdit"
        class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
            <div>
                <h2 class="text-xl font-bold">Edit Status Pemesanan</h2>
                <p class="text-sm text-gray-500">Perbarui status pemesanan.</p>
            </div>
            <button type="button" onclick="dialogEdit.close()"
                class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
        </div>

        <form id="formEditPemesanan" method="POST" class="space-y-5 p-6">
            @csrf
            @method('PUT')

            <label class="block text-sm font-medium">Status
                <select id="editStatus" name="status"
                    class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                    @foreach (App\Models\Pemesanan::STATUS as $value)
                        <option>{{ $value }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-medium">Catatan
                <textarea id="editCatatan" name="catatan"
                    class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950"></textarea>
            </label>

            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <button type="button" onclick="dialogEdit.close()" class="px-4 py-2">Batal</button>
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <script>
        document.querySelectorAll('[data-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('editStatus').value = button.dataset.status;
                document.getElementById('editCatatan').value = button.dataset.catatan === 'null' ? '' : button.dataset.catatan;
                document.getElementById('formEditPemesanan').action = "{{ url('/pemesanan') }}/" + button.dataset.id;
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
