@extends('layouts.app')

@section('title', 'Edit Pelatih')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Edit Pelatih</h1>

    <form method="POST" action="{{ route('pelatih.update', $pelatih) }}"
        class="max-w-xl rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        @csrf
        @method('PUT')

        @include('pelatih._form', ['pelatih' => $pelatih])

        <button type="submit" class="mt-6 rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white">
            Simpan Perubahan
        </button>
    </form>
@endsection
