<?php

namespace App\Http\Controllers;

use App\Models\SaldoAwal;
use Illuminate\Http\Request;

class SaldoAwalController extends Controller
{
    public function index()
    {
        $data = SaldoAwal::orderBy('tanggal_peralihan', 'desc')->paginate(10);
        return view('master.saldo-awal.index', compact('data'));
    }

    public function create()
    {
        return view('master.saldo-awal.form', ['item' => new SaldoAwal()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_peralihan' => 'required|date',
            'total_tbs_kg' => 'required|numeric',
            'total_cpo_kg' => 'required|numeric',
            'total_pk_kg' => 'required|numeric',
            'total_jam_olah' => 'required|numeric',
            'total_hari_proses' => 'required|integer',
            'sum_alb_cpo' => 'required|numeric',
            'sum_oil_losses_tbs' => 'required|numeric',
            'sum_kernel_losses_tbs' => 'required|numeric',
        ]);

        SaldoAwal::create($validated);
        return redirect()->route('saldo-awal.index')->with('success', 'Saldo Awal berhasil ditambahkan.');
    }

    public function edit(SaldoAwal $saldoAwal)
    {
        return view('master.saldo-awal.form', ['item' => $saldoAwal]);
    }

    public function update(Request $request, SaldoAwal $saldoAwal)
    {
        $validated = $request->validate([
            'tanggal_peralihan' => 'required|date',
            'total_tbs_kg' => 'required|numeric',
            'total_cpo_kg' => 'required|numeric',
            'total_pk_kg' => 'required|numeric',
            'total_jam_olah' => 'required|numeric',
            'total_hari_proses' => 'required|integer',
            'sum_alb_cpo' => 'required|numeric',
            'sum_oil_losses_tbs' => 'required|numeric',
            'sum_kernel_losses_tbs' => 'required|numeric',
        ]);

        $saldoAwal->update($validated);
        return redirect()->route('saldo-awal.index')->with('success', 'Saldo Awal berhasil diupdate.');
    }

    public function destroy(SaldoAwal $saldoAwal)
    {
        $saldoAwal->delete();
        return redirect()->route('saldo-awal.index')->with('success', 'Saldo Awal dihapus.');
    }
}
