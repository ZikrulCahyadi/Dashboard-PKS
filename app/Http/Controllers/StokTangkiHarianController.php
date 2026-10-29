<?php

namespace App\Http\Controllers;

use App\Models\StokTangkiHarian;
use Illuminate\Http\Request;

class StokTangkiHarianController extends Controller
{
    public function index()
    {
        $data = StokTangkiHarian::orderBy('tanggal', 'desc')->paginate(10);
        return view('harian.stok-tangki-harian.index', compact('data'));
    }

    public function create()
    {
        return view('harian.stok-tangki-harian.form', ['item' => new StokTangkiHarian()]);
    }

    public function store(Request $request)
    {
        StokTangkiHarian::create($request->except('_token'));
        return redirect()->route('stok-tangki-harian.index')->with('success', 'Berhasil disimpan.');
    }

    public function edit($id)
    {
        $item = StokTangkiHarian::findOrFail($id);
        return view('harian.stok-tangki-harian.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = StokTangkiHarian::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('stok-tangki-harian.index')->with('success', 'Berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = StokTangkiHarian::findOrFail($id);
        $item->delete();
        return redirect()->route('stok-tangki-harian.index')->with('success', 'Berhasil dihapus.');
    }
}
