@extends('layouts.app')

@section('title', 'Detail Pemesanan')
@section('heading', 'Detail Pemesanan #'.$pemesanan->id)
@section('subtitle', 'Ringkasan jadwal, biaya, dan alat olahraga yang disewa.')

@section('header-actions')
    <a href="{{ route('pemesanan.index') }}"
        class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg dark:border-gray-800 dark:bg-gray-900">
            <h2 class="font-bold">Ringkasan</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Pelanggan</dt>
                    <dd class="font-medium">{{ $pemesanan->pelanggan->nama }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Lapangan</dt>
                    <dd class="font-medium">{{ $pemesanan->lapangan->nama_lapangan }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Pelatih</dt>
                    <dd class="font-medium">{{ $pemesanan->pelatih?->nama_pelatih ?: '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Waktu</dt>
                    <dd class="font-medium">{{ $pemesanan->tanggal->format('d/m/Y') }}, {{ substr($pemesanan->jam_mulai, 0, 5) }}-{{ substr($pemesanan->jam_selesai, 0, 5) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                    <dd class="font-medium">{{ $pemesanan->status }}</dd>
                </div>
                @if ($pemesanan->catatan)
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500 dark:text-gray-400">Catatan</dt>
                        <dd class="text-right font-medium">{{ $pemesanan->catatan }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg dark:border-gray-800 dark:bg-gray-900">
            <h2 class="font-bold">Rincian Biaya</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Lapangan</dt>
                    <dd class="font-medium">Rp{{ number_format($pemesanan->biaya_lapangan, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Pelatih</dt>
                    <dd class="font-medium">Rp{{ number_format($pemesanan->biaya_pelatih, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-3 font-bold dark:border-gray-800">
                    <dt>Total</dt>
                    <dd>Rp{{ number_format($pemesanan->total_biaya, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <section class="mt-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-lg dark:border-gray-800 dark:bg-gray-900">
        <h2 class="font-bold">Alat yang disewa</h2>
        <ul class="mt-4 space-y-2 text-sm">
            @forelse ($pemesanan->alat as $alat)
                <li class="flex justify-between border-b border-gray-200 pb-2 dark:border-gray-800">
                    <span>{{ $alat->nama_alat }} × {{ $alat->pivot->jumlah }}</span>
                    <span>Rp{{ number_format($alat->pivot->subtotal, 0, ',', '.') }}</span>
                </li>
            @empty
                <li class="text-gray-500 dark:text-gray-400">Tidak ada alat</li>
            @endforelse
        </ul>
    </section>
@endsection
