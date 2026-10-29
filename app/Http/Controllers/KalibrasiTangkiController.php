<?php

namespace App\Http\Controllers;

use App\Models\KalibrasiTangki;
use Illuminate\Http\Request;

class KalibrasiTangkiController extends Controller
{
    public function index()
    {
        $data = KalibrasiTangki::with('tangki')->paginate(10);
        return view('master.kalibrasi.index', compact('data'));
    }

    public function create()
    {
        return view('master.kalibrasi.form', ['item' => new KalibrasiTangki()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tangki_id' => 'required|exists:tangkis,id',
            'tinggi_cm' => 'required|numeric',
            'volume_liter' => 'required|numeric',
        ]);
        KalibrasiTangki::create($validated);
        return redirect()->route('kalibrasi.index')->with('success', 'Berhasil');
    }

    public function edit(KalibrasiTangki $kalibrasi)
    {
        return view('master.kalibrasi.form', ['item' => $kalibrasi]);
    }

    public function update(Request $request, KalibrasiTangki $kalibrasi)
    {
        $validated = $request->validate([
            'tangki_id' => 'required|exists:tangkis,id',
            'tinggi_cm' => 'required|numeric',
            'volume_liter' => 'required|numeric',
        ]);
        $kalibrasi->update($validated);
        return redirect()->route('kalibrasi.index')->with('success', 'Berhasil');
    }

    public function destroy(KalibrasiTangki $kalibrasi)
    {
        $kalibrasi->delete();
        return redirect()->route('kalibrasi.index')->with('success', 'Berhasil');
    }
}
