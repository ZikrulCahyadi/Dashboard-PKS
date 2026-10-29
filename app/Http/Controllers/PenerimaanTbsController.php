<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanTbs;
use Illuminate\Http\Request;

class PenerimaanTbsController extends Controller
{
    public function index()
    {
        $data = PenerimaanTbs::orderBy('tanggal', 'desc')->paginate(10);
        return view('harian.penerimaan-tbs.index', compact('data'));
    }

    public function create()
    {
        return view('harian.penerimaan-tbs.form', ['item' => new PenerimaanTbs()]);
    }

    public function store(Request $request)
    {
        PenerimaanTbs::create($request->except('_token'));
        return redirect()->route('penerimaan-tbs.index')->with('success', 'Berhasil disimpan.');
    }

    public function edit($id)
    {
        $item = PenerimaanTbs::findOrFail($id);
        return view('harian.penerimaan-tbs.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = PenerimaanTbs::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('penerimaan-tbs.index')->with('success', 'Berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = PenerimaanTbs::findOrFail($id);
        $item->delete();
        return redirect()->route('penerimaan-tbs.index')->with('success', 'Berhasil dihapus.');
    }
}
