<div class="space-y-4">
    <div>
        <label class="text-sm font-medium">Nama</label>
        <input name="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
        @error('nama')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Telepon</label>
        <input name="telepon" value="{{ old('telepon', $pelanggan->telepon ?? '') }}" required
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email', $pelanggan->email ?? '') }}"
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
    </div>

    <div>
        <label class="text-sm font-medium">Level Member</label>
        <select name="level_member"
            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
            @foreach (App\Models\Pelanggan::LEVEL as $value)
                <option {{ old('level_member', $pelanggan->level_member ?? '') === $value ? 'selected' : '' }}>
                    {{ $value }}
                </option>
            @endforeach
        </select>
    </div>
</div>
