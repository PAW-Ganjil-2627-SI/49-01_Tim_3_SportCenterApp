<div class="space-y-4">
    <div>
        <label class="text-sm font-medium">Nama Pelatih</label>
        <input name="nama_pelatih" value="{{ old('nama_pelatih', $pelatih->nama_pelatih ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
        @error('nama_pelatih')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Nomor Lisensi</label>
        <input name="nomor_lisensi" value="{{ old('nomor_lisensi', $pelatih->nomor_lisensi ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Status Lisensi</label>
        <select name="status_lisensi"
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            @foreach (App\Models\Pelatih::STATUS_LISENSI as $value)
                <option {{ old('status_lisensi', $pelatih->status_lisensi ?? '') === $value ? 'selected' : '' }}>
                    {{ $value }}
                </option>
            @endforeach
        </select>
    </div>
</div>
