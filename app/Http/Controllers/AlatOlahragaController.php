<?php

namespace App\Http\Controllers;

use App\Models\AlatOlahraga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlatOlahragaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $alat = AlatOlahraga::query()
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_alat', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('kondisi'), fn ($q) => $q->where('kondisi', $request->kondisi))
            ->latest('id')->paginate(10)->withQueryString();

        return view('alat.index', compact('alat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('alat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        AlatOlahraga::create($request->validate($this->rules()));

        return redirect()->route('alat.index')->with('success', 'Alat olahraga berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AlatOlahraga $alat): View
    {
        return view('alat.edit', compact('alat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AlatOlahraga $alat): RedirectResponse
    {
        $alat->update($request->validate($this->rules($alat)));

        return redirect()->route('alat.index')->with('success', 'Alat olahraga berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AlatOlahraga $alat): RedirectResponse
    {
        if ($alat->pemesanan()->exists()) {
            return back()->with('error', 'Alat masih digunakan dalam pemesanan, tidak bisa dihapus.');
        }
        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Alat olahraga berhasil dihapus.');
    }

    private function rules(?AlatOlahraga $alat = null): array
    {
        $kode = Rule::unique('alat_olahraga', 'kode_alat');
        if ($alat) {
            $kode->ignore($alat);
        }

        return [
            'kode_alat' => ['required', 'string', 'max:255', $kode],
            'nama_alat' => ['required', 'string', 'max:255'],
            'jenis_alat' => ['required', 'string', 'max:255'],
            'kondisi' => ['required', Rule::in(AlatOlahraga::KONDISI)],
            'tarif_sewa' => ['required', 'integer', 'min:0'],
        ];
    }
}
