<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $pelanggans = Pelanggan::query()
            ->when($request->filled('cari'), fn ($q) => $q->where('nama', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('level_member'), fn ($q) => $q->where('level_member', $request->level_member))
            ->latest()->paginate(10)->withQueryString();

        $totalPelanggan = Pelanggan::count();
        $ringkasan = [
            'total' => $totalPelanggan,
            'aktif' => Pelanggan::where('status', 'Aktif')->count(),
            'tidak_aktif' => Pelanggan::where('status', 'Tidak Aktif')->count(),
        ];

        return view('pelanggan.index', compact('pelanggans', 'ringkasan', 'totalPelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['status'] = 'Aktif';
        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan): View
    {
        $pelanggan->load(['pemesanan.lapangan', 'pemesanan.pelatih']);
        $semuaPelanggan = Pelanggan::orderBy('nama')->get();

        return view('pelanggan.show', compact('pelanggan', 'semuaPelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->update($request->validate($this->rules($pelanggan)));

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        if ($pelanggan->pemesanan()->exists()) {
            return back()->with('error', 'Pelanggan masih memiliki pemesanan, tidak bisa dihapus.');
        }
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function toggleStatus(Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->update(['status' => $pelanggan->status === 'Aktif' ? 'Tidak Aktif' : 'Aktif']);

        return redirect()->route('pelanggan.index')->with('success', 'Status pelanggan berhasil diperbarui.');
    }

    private function rules(?Pelanggan $pelanggan = null): array
    {
        $emailRule = Rule::unique('pelanggan', 'email');
        if ($pelanggan) {
            $emailRule->ignore($pelanggan);
        }

        return [
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', $emailRule],
            'level_member' => ['required', Rule::in(Pelanggan::LEVEL)],
        ];
    }
}
