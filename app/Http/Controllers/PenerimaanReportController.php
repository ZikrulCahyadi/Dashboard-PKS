<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PenerimaanTbsService;

class PenerimaanReportController extends Controller
{
    protected $penerimaanService;

    public function __construct(PenerimaanTbsService $penerimaanService)
    {
        $this->penerimaanService = $penerimaanService;
    }

    public function index(Request $request)
    {
        $data = $this->penerimaanService->getData($request->input('tanggal'));

        return view('penerimaan.index', $data);
    }
}
