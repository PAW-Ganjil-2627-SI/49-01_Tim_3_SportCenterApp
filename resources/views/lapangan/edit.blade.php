@extends('layouts.app')

@section('title', 'Edit Lapangan')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Edit Lapangan</h1>

    <form method="POST" action="{{ route('lapangan.update', $lapangan) }}" enctype="multipart/form-data"
        class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        @csrf
        @method('PUT')

        @include('lapangan._form', ['lapangan' => $lapangan])

        <button type="submit" class="mt-6 rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white">
            Simpan Perubahan
        </button>
    </form>
@endsection
