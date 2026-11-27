<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="text-sm font-medium">Kode Alat</label>
        <input name="kode_alat" value="{{ old('kode_alat', $alat->kode_alat ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Nama Alat</label>
        <input name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Jenis Alat</label>
        <input name="jenis_alat" value="{{ old('jenis_alat', $alat->jenis_alat ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Tarif Sewa</label>
        <input type="number" min="0" name="tarif_sewa" value="{{ old('tarif_sewa', $alat->tarif_sewa ?? 0) }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-medium">Kondisi</label>
        <select name="kondisi"
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            @foreach (App\Models\AlatOlahraga::KONDISI as $value)
                <option {{ old('kondisi', $alat->kondisi ?? '') === $value ? 'selected' : '' }}>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>
