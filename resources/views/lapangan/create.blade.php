@extends('layouts.app')

@section('title', 'Tambah Lapangan')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Tambah Lapangan</h1>

    <form method="POST" action="{{ route('lapangan.store') }}" enctype="multipart/form-data"
        class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        @csrf

        @include('lapangan._form')

        <button type="submit" class="mt-6 rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white">
            Simpan
        </button>
    </form>
@endsection
