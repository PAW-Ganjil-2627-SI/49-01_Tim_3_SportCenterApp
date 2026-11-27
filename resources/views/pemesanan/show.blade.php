@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Detail Pemesanan #{{ $pemesanan->id }}</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
            <h2 class="font-bold">Ringkasan</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt>Pelanggan</dt>
                    <dd>{{ $pemesanan->pelanggan->nama }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt>Lapangan</dt>
                    <dd>{{ $pemesanan->lapangan->nama_lapangan }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt>Pelatih</dt>
                    <dd>{{ $pemesanan->pelatih?->nama_pelatih ?: '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt>Waktu</dt>
                    <dd>{{ $pemesanan->tanggal->format('d/m/Y') }}, {{ substr($pemesanan->jam_mulai, 0, 5) }}-{{ substr($pemesanan->jam_selesai, 0, 5) }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
            <h2 class="font-bold">Rincian Biaya</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt>Lapangan</dt>
                    <dd>Rp{{ number_format($pemesanan->biaya_lapangan, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt>Pelatih</dt>
                    <dd>Rp{{ number_format($pemesanan->biaya_pelatih, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between border-t pt-3 font-bold">
                    <dt>Total</dt>
                    <dd>Rp{{ number_format($pemesanan->total_biaya, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950">
        <h2 class="font-bold">Alat yang disewa</h2>
        <ul class="mt-4 space-y-2 text-sm">
            @forelse ($pemesanan->alat as $alat)
                <li class="flex justify-between border-b pb-2 dark:border-slate-800">
                    <span>{{ $alat->nama_alat }} × {{ $alat->pivot->jumlah }}</span>
                    <span>Rp{{ number_format($alat->pivot->subtotal, 0, ',', '.') }}</span>
                </li>
            @empty
                <li class="text-slate-500">Tidak ada alat</li>
            @endforelse
        </ul>
    </section>
@endsection
