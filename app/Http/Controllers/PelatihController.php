<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index() {
        $daftar_pelatih = Pelatih::all();
        return view('pelatih', compact('daftar_pelatih'));
    }

    public function store(Request $request) {
        Pelatih::create($request->all());
        return redirect('/');
    }

    public function update(Request $request, $id) {
        $pelatih = Pelatih::findOrFail($id);
        $pelatih->update($request->all());
        return redirect('/');
    }

    public function destroy($id) {
        $pelatih = Pelatih::find($id);
        if ($pelatih) {
            $pelatih->delete();
        }
        return redirect('/');
    }
}