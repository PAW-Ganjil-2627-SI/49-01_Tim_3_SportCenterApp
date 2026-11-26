<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelatihController extends Controller
{
    public function index(Request $request): View
    {
        $pelatih = Pelatih::query()
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_pelatih', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status_lisensi', $request->status))
            ->latest()->paginate(10)->withQueryString();

        return view('pelatih.index', compact('pelatih'));
    }

    public function create(): View
    {
        return view('pelatih.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Pelatih::create($request->validate($this->rules()));

        return redirect()->route('pelatih.index')->with('success', 'Pelatih berhasil ditambahkan.');
    }

    public function show(string $id) {}

    public function edit(Pelatih $pelatih): View
    {
        return view('pelatih.edit', compact('pelatih'));
    }

    public function update(Request $request, Pelatih $pelatih): RedirectResponse
    {
        $pelatih->update($request->validate($this->rules($pelatih)));

        return redirect()->route('pelatih.index')->with('success', 'Pelatih berhasil diperbarui.');
    }

    public function destroy(Pelatih $pelatih): RedirectResponse
    {
        if ($pelatih->pemesanan()->exists()) {
            return back()->with('error', 'Pelatih masih dipakai pemesanan, tidak bisa dihapus.');
        }
        $pelatih->delete();

        return redirect()->route('pelatih.index')->with('success', 'Pelatih berhasil dihapus.');
    }

    private function rules(?Pelatih $pelatih = null): array
    {
        $lisensi = Rule::unique('pelatihs', 'nomor_lisensi');
        if ($pelatih) {
            $lisensi->ignore($pelatih);
        }

        return [
            'nama_pelatih' => ['required', 'string', 'max:255'],
            'nomor_lisensi' => ['required', 'string', 'max:255', $lisensi],
            'status_lisensi' => ['required', Rule::in(Pelatih::STATUS_LISENSI)],
        ];
    }
}
