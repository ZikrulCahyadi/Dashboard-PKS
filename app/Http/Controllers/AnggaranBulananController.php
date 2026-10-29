<?php

namespace App\Http\Controllers;

use App\Models\AnggaranBulanan;
use Illuminate\Http\Request;

class AnggaranBulananController extends Controller
{
    public function index()
    {
        $data = AnggaranBulanan::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->paginate(10);
        return view('master.anggaran.index', compact('data'));
    }

    public function create()
    {
        return view('master.anggaran.form', ['item' => new AnggaranBulanan()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|integer',
            'bulan' => 'required|integer',
            'tbs_kg' => 'required|numeric',
            'cpo_kg' => 'required|numeric',
            'pk_kg' => 'required|numeric',
            'jam_olah' => 'required|numeric',
            'hari_proses' => 'required|integer',
            'kapasitas_standar' => 'required|numeric',
            'standar_alb' => 'required|numeric',
            'kadar_air' => 'required|numeric',
            'kadar_kotoran' => 'required|numeric',
            'standar_oil_losses' => 'required|numeric',
            'standar_kernel_losses' => 'required|numeric',
        ]);

        AnggaranBulanan::create($validated);
        return redirect()->route('anggaran.index')->with('success', 'Anggaran Bulanan berhasil ditambahkan.');
    }

    public function edit(AnggaranBulanan $anggaran)
    {
        return view('master.anggaran.form', ['item' => $anggaran]);
    }

    public function update(Request $request, AnggaranBulanan $anggaran)
    {
        $validated = $request->validate([
            'tahun' => 'required|integer',
            'bulan' => 'required|integer',
            'tbs_kg' => 'required|numeric',
            'cpo_kg' => 'required|numeric',
            'pk_kg' => 'required|numeric',
            'jam_olah' => 'required|numeric',
            'hari_proses' => 'required|integer',
            'kapasitas_standar' => 'required|numeric',
            'standar_alb' => 'required|numeric',
            'kadar_air' => 'required|numeric',
            'kadar_kotoran' => 'required|numeric',
            'standar_oil_losses' => 'required|numeric',
            'standar_kernel_losses' => 'required|numeric',
        ]);

        $anggaran->update($validated);
        return redirect()->route('anggaran.index')->with('success', 'Anggaran Bulanan berhasil diupdate.');
    }

    public function destroy(AnggaranBulanan $anggaran)
    {
        $anggaran->delete();
        return redirect()->route('anggaran.index')->with('success', 'Anggaran Bulanan dihapus.');
    }
}
