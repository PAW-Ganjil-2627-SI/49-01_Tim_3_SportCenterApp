@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Edit Alat Olahraga</h1>

    <form method="POST" action="{{ route('alat.update', $alat) }}"
        class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        @csrf
        @method('PUT')

        @include('alat._form', ['alat' => $alat])

        <button type="submit" class="mt-6 rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white">
            Simpan Perubahan
        </button>
    </form>
@endsection
