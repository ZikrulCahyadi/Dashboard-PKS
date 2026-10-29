<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnggaranBulanan;

class AnggaranTahunanController extends Controller
{
    public function index()
    {
        // 403 authorization checking is already in routes middleware
        return view('master.anggaran.index');
    }
}
