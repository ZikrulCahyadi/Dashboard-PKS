<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function lph()
    {
        return view('laporan.lph');
    }

    public function rendM()
    {
        return view('laporan.rend-m');
    }

    public function prodM()
    {
        return view('laporan.prod-m');
    }

    public function rendD()
    {
        return view('laporan.rend-d');
    }
}
