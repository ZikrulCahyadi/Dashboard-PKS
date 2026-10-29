<?php

namespace App\Http\Controllers;

use App\Models\Tangki;
use Illuminate\Http\Request;

class TangkiController extends Controller
{
    public function index()
    {
        $data = Tangki::paginate(10);
        return view('master.tangki.index', compact('data'));
    }

    public function create()
    {
        return view('master.tangki.form', ['item' => new Tangki()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:tangkis',
            'nama' => 'required',
            'jenis_produk' => 'required|in:CPO,PK,Limbah,Lainnya',
        ]);
        Tangki::create($validated);
        return redirect()->route('tangki.index')->with('success', 'Berhasil');
    }

    public function edit(Tangki $tangki)
    {
        return view('master.tangki.form', ['item' => $tangki]);
    }

    public function update(Request $request, Tangki $tangki)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:tangkis,kode,' . $tangki->id,
            'nama' => 'required',
            'jenis_produk' => 'required|in:CPO,PK,Limbah,Lainnya',
        ]);
        $tangki->update($validated);
        return redirect()->route('tangki.index')->with('success', 'Berhasil');
    }

    public function destroy(Tangki $tangki)
    {
        $tangki->delete();
        return redirect()->route('tangki.index')->with('success', 'Berhasil');
    }
}
