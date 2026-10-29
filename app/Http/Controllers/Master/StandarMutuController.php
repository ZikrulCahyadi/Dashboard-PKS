<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StandarTahunan;

class StandarMutuController extends Controller
{
    public function index()
    {
        // 403 authorization checking is already in routes middleware
        return view('master.standar.index');
    }
}
