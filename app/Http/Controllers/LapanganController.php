<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LapanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $lapangan = Lapangan::query()
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_lapangan', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status_lapangan', $request->status))
            ->latest('id_lapangan')->paginate(10)->withQueryString();

        $ringkasan = [
            'total' => Lapangan::count(),
            'baik' => Lapangan::where('status_lapangan', 'Baik')->count(),
            'perbaikan' => Lapangan::where('status_lapangan', 'Perbaikan')->count(),
        ];

        return view('lapangan.index', compact('lapangan', 'ringkasan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('lapangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('lapangan', 'public');
        }
        Lapangan::create($data);

        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil ditambahkan.');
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
    public function edit(Lapangan $lapangan): View
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lapangan $lapangan): RedirectResponse
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('gambar')) {
            if ($lapangan->gambar) {
                Storage::disk('public')->delete($lapangan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('lapangan', 'public');
        }
        $lapangan->update($data);

        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lapangan $lapangan): RedirectResponse
    {
        if ($lapangan->pemesanan()->exists()) {
            return back()->with('error', 'Lapangan masih dipakai pemesanan, tidak bisa dihapus.');
        }
        if ($lapangan->gambar) {
            Storage::disk('public')->delete($lapangan->gambar);
        }
        $lapangan->delete();

        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_lapangan' => ['required', 'string', 'max:255'],
            'jenis_permukaan' => ['required', 'string', 'max:255'],
            'ukuran' => ['nullable', 'string', 'max:255'],
            'status_lapangan' => ['required', Rule::in(Lapangan::STATUS)],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ];
    }
}
