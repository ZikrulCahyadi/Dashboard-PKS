<?php

namespace App\Http\Controllers;

use App\Models\LabHarian;
use Illuminate\Http\Request;

class LabHarianController extends Controller
{
    public function index()
    {
        $data = LabHarian::orderBy('tanggal', 'desc')->paginate(10);
        return view('harian.lab-harian.index', compact('data'));
    }

    public function create()
    {
        return view('harian.lab-harian.form', ['item' => new LabHarian()]);
    }

    public function store(Request $request)
    {
        LabHarian::create($request->except('_token'));
        return redirect()->route('lab-harian.index')->with('success', 'Berhasil disimpan.');
    }

    public function edit($id)
    {
        $item = LabHarian::findOrFail($id);
        return view('harian.lab-harian.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = LabHarian::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('lab-harian.index')->with('success', 'Berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = LabHarian::findOrFail($id);
        $item->delete();
        return redirect()->route('lab-harian.index')->with('success', 'Berhasil dihapus.');
    }
}
