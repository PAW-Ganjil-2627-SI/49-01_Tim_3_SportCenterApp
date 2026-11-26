<?php

namespace App\Http\Controllers;

use App\Models\AlatOlahraga;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Pelatih;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PemesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'lapangan', 'pelatih'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(10)->withQueryString();

        return view('pemesanan.index', array_merge(compact('pemesanan'), $this->formData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pemesanan.create', $this->formData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $this->validateAvailability($request);

        return DB::transaction(function () use ($request, $data) {
            $durasi = $this->durationHours($data['jam_mulai'], $data['jam_selesai']);
            $lapanganCost = $durasi * (int) config('sportcenter.tarif_lapangan_per_jam');
            $pelatihCost = $data['pelatih_id']
                ? $durasi * (int) config('sportcenter.tarif_pelatih_per_jam')
                : 0;

            $pemesanan = Pemesanan::create(array_merge($data, [
                'biaya_lapangan' => $lapanganCost,
                'biaya_pelatih' => $pelatihCost,
                'total_biaya' => $lapanganCost + $pelatihCost,
            ]));

            $alatTotal = 0;
            foreach ($request->input('alat', []) as $alatId => $jumlah) {
                $jumlah = (int) $jumlah;
                if ($jumlah < 1) {
                    continue;
                }

                $alat = AlatOlahraga::findOrFail($alatId);
                $subtotal = $jumlah * (int) $alat->tarif_sewa;
                $pemesanan->alat()->attach($alatId, [
                    'jumlah' => $jumlah,
                    'tarif_saat_sewa' => $alat->tarif_sewa,
                    'subtotal' => $subtotal,
                ]);
                $alatTotal += $subtotal;
            }

            $pemesanan->update(['total_biaya' => $lapanganCost + $pelatihCost + $alatTotal]);

            return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil ditambahkan.');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemesanan $pemesanan): View
    {
        $pemesanan->load(['pelanggan', 'lapangan', 'pelatih', 'alat']);

        return view('pemesanan.show', compact('pemesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemesanan $pemesanan): View
    {
        $pemesanan->load('alat');

        return view('pemesanan.edit', array_merge($this->formData(), compact('pemesanan')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        $data = $request->validate($this->rules(true));
        $pemesanan->update(['status' => $data['status'], 'catatan' => $data['catatan'] ?? null]);

        return redirect()->route('pemesanan.index')->with('success', 'Status pemesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemesanan $pemesanan): RedirectResponse
    {
        $pemesanan->delete();

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'pelanggan' => Pelanggan::where('status', 'Aktif')->get(),
            'lapangan' => Lapangan::where('status_lapangan', 'Baik')->get(),
            'pelatih' => Pelatih::where('status_lisensi', 'Aktif')->get(),
            'alat' => AlatOlahraga::where('kondisi', 'Baik')->get(),
        ];
    }

    private function rules(bool $statusOnly = false): array
    {
        if ($statusOnly) {
            return [
                'status' => ['required', Rule::in(Pemesanan::STATUS)],
                'catatan' => ['nullable', 'string'],
            ];
        }

        return [
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'id_lapangan' => ['required', 'exists:lapangan,id_lapangan'],
            'pelatih_id' => ['nullable', 'exists:pelatihs,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'status' => ['required', Rule::in(Pemesanan::STATUS)],
            'catatan' => ['nullable', 'string'],
        ];
    }

    private function validateAvailability(Request $request): void
    {
        $bentrok = Pemesanan::where('id_lapangan', $request->id_lapangan)
            ->whereDate('tanggal', $request->tanggal)
            ->where('status', '!=', 'Dibatalkan')
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Lapangan bentrok dengan pemesanan pada waktu tersebut.',
            ]);
        }
    }

    private function durationHours(string $mulai, string $selesai): float
    {
        $mulaiTime = Carbon::createFromFormat('H:i', $mulai);
        $selesaiTime = Carbon::createFromFormat('H:i', $selesai);

        return max(0.5, $mulaiTime->diffInMinutes($selesaiTime) / 60);
    }
}
