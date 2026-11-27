@extends('layouts.app')

@section('title', 'Edit Status Pemesanan')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Edit Status Pemesanan</h1>

    <form method="POST" action="{{ route('pemesanan.update', $pemesanan) }}"
        class="max-w-xl space-y-4 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        @csrf
        @method('PUT')

        <div>
            <label class="text-sm font-medium">Status</label>
            <select name="status"
                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">
                @foreach (App\Models\Pemesanan::STATUS as $value)
                    <option {{ $pemesanan->status === $value ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Catatan</label>
            <textarea name="catatan"
                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-900">{{ old('catatan', $pemesanan->catatan) }}</textarea>
        </div>

        <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white">
            Simpan
        </button>
    </form>
@endsection
