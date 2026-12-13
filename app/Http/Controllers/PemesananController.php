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
    public function index(Request $request): View
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'lapangan', 'pelatih'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(10)->withQueryString();

        return view('pemesanan.index', array_merge(compact('pemesanan'), $this->formData()));
    }

    public function create(): View
    {
        return view('pemesanan.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $alatInput = $data['alat'] ?? [];
        unset($data['alat']);

        $jamMulai = Carbon::createFromFormat('H:i', $data['jam_mulai'])->format('H:i:s');
        $jamSelesai = Carbon::createFromFormat('H:i', $data['jam_selesai'])->format('H:i:s');
        $data['jam_mulai'] = $jamMulai;
        $data['jam_selesai'] = $jamSelesai;

        $this->validateAvailability($data);
        $selectedAlat = $this->resolveSelectedAlat($alatInput);

        return DB::transaction(function () use ($data, $selectedAlat) {
            $durasi = $this->durationHours($data['jam_mulai'], $data['jam_selesai']);
            $lapanganCost = $durasi * (int) config('sportcenter.tarif_lapangan_per_jam');
            $pelatihCost = ! empty($data['pelatih_id']) ? $durasi * (int) config('sportcenter.tarif_pelatih_per_jam') : 0;

            $pemesanan = Pemesanan::create(array_merge($data, [
                'biaya_lapangan' => $lapanganCost,
                'biaya_pelatih' => $pelatihCost,
                'total_biaya' => $lapanganCost + $pelatihCost,
            ]));

            $alatTotal = 0;
            foreach ($selectedAlat as $item) {
                $subtotal = $item['jumlah'] * (int) $item['alat']->tarif_sewa;
                $pemesanan->alat()->attach($item['alat']->id, [
                    'jumlah' => $item['jumlah'],
                    'tarif_saat_sewa' => $item['alat']->tarif_sewa,
                    'subtotal' => $subtotal,
                ]);
                $alatTotal += $subtotal;
            }

            $pemesanan->update(['total_biaya' => $lapanganCost + $pelatihCost + $alatTotal]);

            return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil ditambahkan.');
        });
    }

    public function show(Pemesanan $pemesanan): View
    {
        $pemesanan->load(['pelanggan', 'lapangan', 'pelatih', 'alat']);

        return view('pemesanan.show', compact('pemesanan'));
    }

    public function edit(Pemesanan $pemesanan): View
    {
        $pemesanan->load('alat');

        return view('pemesanan.edit', array_merge($this->formData(), compact('pemesanan')));
    }

    public function update(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        $data = $request->validate($this->rules(true));
        $pemesanan->update(['status' => $data['status'], 'catatan' => $data['catatan'] ?? null]);

        return redirect()->route('pemesanan.index')->with('success', 'Status pemesanan berhasil diperbarui.');
    }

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
            'pelanggan_id' => ['required', Rule::exists('pelanggan', 'id')->where('status', 'Aktif')],
            'id_lapangan' => ['required', Rule::exists('lapangan', 'id_lapangan')->where('status_lapangan', 'Baik')],
            'pelatih_id' => ['nullable', Rule::exists('pelatihs', 'id')->where('status_lisensi', 'Aktif')],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'status' => ['required', Rule::in(Pemesanan::STATUS)],
            'catatan' => ['nullable', 'string'],
            'alat' => ['nullable', 'array'],
            'alat.*' => ['nullable', 'integer', 'min:0'],
        ];
    }

    private function validateAvailability(array $data): void
    {
        $bentrokLapangan = Pemesanan::where('id_lapangan', $data['id_lapangan'])
            ->whereDate('tanggal', $data['tanggal'])
            ->where('status', '!=', 'Dibatalkan')
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        if ($bentrokLapangan) {
            throw ValidationException::withMessages(['jam_mulai' => 'Lapangan bentrok dengan pemesanan pada waktu tersebut.']);
        }

        if (! empty($data['pelatih_id'])) {
            $bentrokPelatih = Pemesanan::where('pelatih_id', $data['pelatih_id'])
                ->whereDate('tanggal', $data['tanggal'])
                ->where('status', '!=', 'Dibatalkan')
                ->where('jam_mulai', '<', $data['jam_selesai'])
                ->where('jam_selesai', '>', $data['jam_mulai'])
                ->exists();

            if ($bentrokPelatih) {
                throw ValidationException::withMessages(['pelatih_id' => 'Pelatih bentrok dengan pemesanan pada waktu tersebut.']);
            }
        }
    }

    /**
     * @param  array<int|string, mixed>  $alatInput
     * @return list<array{alat: AlatOlahraga, jumlah: int}>
     */
    private function resolveSelectedAlat(array $alatInput): array
    {
        $selected = [];

        foreach ($alatInput as $alatId => $jumlah) {
            $jumlah = (int) $jumlah;
            if ($jumlah < 1) {
                continue;
            }

            $alat = AlatOlahraga::whereKey($alatId)->where('kondisi', 'Baik')->first();
            if (! $alat) {
                throw ValidationException::withMessages(['alat' => 'Alat olahraga yang dipilih tidak tersedia atau perlu perbaikan.']);
            }

            $selected[] = ['alat' => $alat, 'jumlah' => $jumlah];
        }

        return $selected;
    }

    private function durationHours(string $mulai, string $selesai): float
    {
        $mulaiTime = Carbon::createFromFormat('H:i:s', $mulai);
        $selesaiTime = Carbon::createFromFormat('H:i:s', $selesai);

        return max(0.5, $mulaiTime->diffInMinutes($selesaiTime) / 60);
    }
}
