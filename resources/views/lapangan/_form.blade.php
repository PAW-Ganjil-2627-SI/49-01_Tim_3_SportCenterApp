<div class="space-y-4">
    <div>
        <label class="text-sm font-medium">Nama Lapangan</label>
        <input name="nama_lapangan"
            value="{{ old('nama_lapangan', $lapangan->nama_lapangan ?? '') }}"
            required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">

        @error('nama_lapangan')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Jenis Permukaan</label>
        <input name="jenis_permukaan"
            value="{{ old('jenis_permukaan', $lapangan->jenis_permukaan ?? '') }}"
            required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Ukuran</label>
        <input name="ukuran"
            value="{{ old('ukuran', $lapangan->ukuran ?? '') }}"
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Status</label>
        <select name="status_lapangan"
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            @foreach (App\Models\Lapangan::STATUS as $status)
                <option {{ old('status_lapangan', $lapangan->status_lapangan ?? '') === $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="text-sm font-medium">Gambar</label>
        <input type="file" name="gambar" accept="image/*"
            class="mt-1.5 w-full">
    </div>
</div>
