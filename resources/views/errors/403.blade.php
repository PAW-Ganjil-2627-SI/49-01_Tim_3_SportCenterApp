@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title','Akses Ditolak')
@section('heading','Akses ditolak')
@section('content')
<div class="py-10 text-center">
    <p class="text-6xl font-bold text-rose-600">403</p>
    <p class="mt-4 text-slate-600 dark:text-slate-300">Anda tidak memiliki izin untuk membuka halaman ini.</p>
    @if(auth()->check())
        <a href="{{ route('lapangan.index') }}" class="mt-6 inline-block rounded-xl bg-indigo-600 px-4 py-2.5 text-white">Kembali ke lapangan</a>
    @else
        <a href="{{ route('login') }}" class="mt-6 inline-block rounded-xl bg-indigo-600 px-4 py-2.5 text-white">Masuk</a>
    @endif
</div>
@endsection
