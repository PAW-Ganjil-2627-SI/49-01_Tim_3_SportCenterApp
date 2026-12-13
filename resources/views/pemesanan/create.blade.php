@extends('layouts.app')

@section('title', 'Tambah Pemesanan')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Tambah Pemesanan</h1>

    <form method="POST" action="{{ route('pemesanan.store') }}"
        class="max-w-3xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-sm font-medium">Pelanggan</label>
                <select name="pelanggan_id" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
                    <option value="">Pilih pelanggan</option>
                    @foreach ($pelanggan as $item)
                        <option value="{{ $item->id }}" {{ old('pelanggan_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Lapangan</label>
                <select name="id_lapangan" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
                    <option value="">Pilih lapangan</option>
                    @foreach ($lapangan as $item)
                        <option value="{{ $item->id_lapangan }}" {{ old('id_lapangan') == $item->id_lapangan ? 'selected' : '' }}>
                            {{ $item->nama_lapangan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Tanggal</label>
                <input type="date" name="tanggal" min="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            </div>

            <div>
                <label class="text-sm font-medium">Pelatih (opsional)</label>
                <select name="pelatih_id"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
                    <option value="">Tanpa pelatih</option>
                    @foreach ($pelatih as $item)
                        <option value="{{ $item->id }}" {{ old('pelatih_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_pelatih }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Jam Mulai</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            </div>

            <div>
                <label class="text-sm font-medium">Jam Selesai</label>
                <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            </div>
        </div>

        <div>
            <label class="text-sm font-medium">Status</label>
            <select name="status"
                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
                @foreach (App\Models\Pemesanan::STATUS as $value)
                    <option>{{ $value }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Alat (jumlah)</label>
            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                @foreach ($alat as $item)
                    <label class="flex items-center justify-between rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                        <span>{{ $item->nama_alat }}</span>
                        <input type="number" min="0" name="alat[{{ $item->id }}]" value="0"
                            class="w-20 rounded-lg border border-slate-300 px-2 py-1 dark:border-slate-700 dark:bg-slate-900">
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="text-sm font-medium">Catatan</label>
            <textarea name="catatan"
                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">{{ old('catatan') }}</textarea>
        </div>

        @foreach ($errors->all() as $error)
            <p class="text-sm text-rose-600">{{ $error }}</p>
        @endforeach

        <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white">
            Simpan Pemesanan
        </button>
    </form>
@endsection
