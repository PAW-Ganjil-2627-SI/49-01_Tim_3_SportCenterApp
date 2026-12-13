@extends('layouts.app')
@section('title','Pelatih')
@section('heading','Modul Pelatih')
@section('subtitle','Kelola pelatih dan status lisensi.')
@section('header-actions')
<button type="button" onclick="dialogTambah.showModal()" class="rounded-xl bg-indigo-600 px-5 py-2.5 font-medium text-white shadow-lg shadow-indigo-600/30">Tambah Pelatih</button>
@endsection
@section('content')
<section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
    <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800">
        <h2 class="text-lg font-bold">Daftar Pelatih</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-gray-800/50">
                    <th class="px-5 py-4">Nama</th>
                    <th>Lisensi</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelatih as $item)
                <tr class="border-b border-gray-200 dark:border-gray-800">
                    <td class="px-5 py-4 font-semibold">{{ $item->nama_pelatih }}</td>
                    <td>{{ $item->nomor_lisensi }}</td>
                    <td>{{ $item->status_lisensi }}</td>
                    <td class="px-5 py-4 text-center">
                        <button type="button" data-edit data-id="{{ $item->id }}" data-nama="{{ $item->nama_pelatih }}" data-lisensi="{{ $item->nomor_lisensi }}" data-status="{{ $item->status_lisensi }}" class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-600">Edit</button>
                        <form class="inline" method="POST" action="{{ route('pelatih.destroy',$item) }}" onsubmit="return confirm('Yakin ingin menghapus pelatih ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="ml-2 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-1.5 text-xs font-semibold text-rose-600">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-400">Data pelatih tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $pelatih->links() }}
    </div>
</section>

<dialog id="dialogTambah" class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900">
    <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
        <div>
            <h2 class="text-xl font-bold">Tambah Pelatih</h2>
            <p class="text-sm text-gray-500">Masukkan data pelatih baru.</p>
        </div>
        <button type="button" onclick="dialogTambah.close()" class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
    </div>
    <form method="POST" action="{{ route('pelatih.store') }}" class="space-y-5 p-6">
        @csrf
        <div class="space-y-4">
            <label class="block text-sm font-medium">
                Nama Pelatih
                <input name="nama_pelatih" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
            </label>
            <label class="block text-sm font-medium">
                Nomor Lisensi
                <input name="nomor_lisensi" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
            </label>
            <label class="block text-sm font-medium">
                Status Lisensi
                <select name="status_lisensi" class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                    @foreach(App\Models\Pelatih::STATUS_LISENSI as $value)
                    <option>{{ $value }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
            <button type="button" onclick="dialogTambah.close()" class="px-4 py-2">Batal</button>
            <button class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Data</button>
        </div>
    </form>
</dialog>

<dialog id="dialogEdit" class="fixed left-1/2 top-1/2 m-0 w-11/12 max-w-xl -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white p-0 shadow-2xl backdrop:bg-black/60 dark:border-gray-800 dark:bg-gray-900">
    <div class="flex justify-between border-b border-gray-200 p-6 dark:border-gray-800">
        <div>
            <h2 class="text-xl font-bold">Edit Pelatih</h2>
            <p class="text-sm text-gray-500">Perbarui data pelatih.</p>
        </div>
        <button type="button" onclick="dialogEdit.close()" class="h-8 rounded-lg bg-gray-200 px-2 dark:bg-gray-800">&times;</button>
    </div>
    <form id="formEditPelatih" method="POST" class="space-y-5 p-6">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <label class="block text-sm font-medium">
                Nama Pelatih
                <input id="editNama" name="nama_pelatih" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
            </label>
            <label class="block text-sm font-medium">
                Nomor Lisensi
                <input id="editLisensi" name="nomor_lisensi" required class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
            </label>
            <label class="block text-sm font-medium">
                Status Lisensi
                <select id="editStatus" name="status_lisensi" class="mt-1.5 w-full rounded-xl border border-gray-300 px-4 py-2.5 dark:border-gray-800 dark:bg-gray-950">
                    @foreach(App\Models\Pelatih::STATUS_LISENSI as $value)
                    <option>{{ $value }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="flex justify-end gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
            <button type="button" onclick="dialogEdit.close()" class="px-4 py-2">Batal</button>
            <button class="rounded-xl bg-indigo-600 px-6 py-2.5 font-medium text-white">Simpan Perubahan</button>
        </div>
    </form>
</dialog>

<script>
    document.querySelectorAll('[data-edit]').forEach(b=>b.addEventListener('click',()=>{
        document.getElementById('editNama').value=b.dataset.nama;
        document.getElementById('editLisensi').value=b.dataset.lisensi;
        document.getElementById('editStatus').value=b.dataset.status;
        document.getElementById('formEditPelatih').action="{{ url('/pelatih') }}/"+b.dataset.id;
        dialogEdit.showModal();
    }));
    document.querySelectorAll('dialog').forEach(d=>d.addEventListener('click',e=>{if(e.target===d)d.close()}));
</script>
@endsection
