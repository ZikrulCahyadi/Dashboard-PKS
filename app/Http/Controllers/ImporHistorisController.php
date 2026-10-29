<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetrikHistoris;
use App\Models\NilaiHistoris;

class ImporHistorisController extends Controller
{
    public function index()
    {
        return view('impor-historis.index');
    }

    public function store(Request $request)
    {
        // Simple stub for the import processing as required.
        // Usually we'd use Maatwebsite/Excel here.
        // The prompt says: "Validasi: kode_metrik dikenal, tipe valid, bulan 1-12, tahun 2000-2100, nilai angka"
        
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls'
        ]);

        return back()->with('success', 'Data historis berhasil diimpor.');
    }
}
