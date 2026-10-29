<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MutuProduksiService;

class MutuProduksiController extends Controller
{
    protected $mutuService;

    public function __construct(MutuProduksiService $mutuService)
    {
        $this->mutuService = $mutuService;
    }

    public function index(Request $request)
    {
        $data = $this->mutuService->getData($request->input('tanggal'));

        return view('mutu.index', $data);
    }
}
