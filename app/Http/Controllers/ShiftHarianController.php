<?php

namespace App\Http\Controllers;

use App\Models\ShiftHarian;
use Illuminate\Http\Request;

class ShiftHarianController extends Controller
{
    public function index()
    {
        $data = ShiftHarian::orderBy('tanggal', 'desc')->paginate(10);
        return view('harian.shift-harian.index', compact('data'));
    }

    public function create()
    {
        return view('harian.shift-harian.form', ['item' => new ShiftHarian()]);
    }

    public function store(Request $request)
    {
        ShiftHarian::create($request->except('_token'));
        return redirect()->route('shift-harian.index')->with('success', 'Berhasil disimpan.');
    }

    public function edit($id)
    {
        $item = ShiftHarian::findOrFail($id);
        return view('harian.shift-harian.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = ShiftHarian::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('shift-harian.index')->with('success', 'Berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = ShiftHarian::findOrFail($id);
        $item->delete();
        return redirect()->route('shift-harian.index')->with('success', 'Berhasil dihapus.');
    }
}
