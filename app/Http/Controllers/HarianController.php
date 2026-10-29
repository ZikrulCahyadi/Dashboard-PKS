<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HarianController extends Controller
{
    public function index($modul)
    {
        $config = config('form-input.modul.' . $modul);
        if (!$config) abort(404);
        
        return view('harian.index', compact('modul', 'config'));
    }

    public function store(Request $request, $modul)
    {
        $config = config('form-input.modul.' . $modul);
        if (!$config) abort(404);

        // TODO: Handle batch upsert logic here
        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }
}
