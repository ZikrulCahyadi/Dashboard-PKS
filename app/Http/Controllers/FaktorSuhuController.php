<?php

namespace App\Http\Controllers;

use App\Models\FaktorSuhu;
use Illuminate\Http\Request;

class FaktorSuhuController extends Controller
{
    public function index()
    {
        $data = FaktorSuhu::with('tangki')->paginate(10);
        return view('master.faktor-suhu.index', compact('data'));
    }

    public function create()
    {
        return view('master.faktor-suhu.form', ['item' => new FaktorSuhu()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tangki_id' => 'required|exists:tangkis,id',
            'suhu_c' => 'required|numeric',
            'berat_jenis' => 'required|numeric',
        ]);
        FaktorSuhu::create($validated);
        return redirect()->route('faktor-suhu.index')->with('success', 'Berhasil');
    }

    public function edit(FaktorSuhu $faktor_suhu)
    {
        return view('master.faktor-suhu.form', ['item' => $faktor_suhu]);
    }

    public function update(Request $request, FaktorSuhu $faktor_suhu)
    {
        $validated = $request->validate([
            'tangki_id' => 'required|exists:tangkis,id',
            'suhu_c' => 'required|numeric',
            'berat_jenis' => 'required|numeric',
        ]);
        $faktor_suhu->update($validated);
        return redirect()->route('faktor-suhu.index')->with('success', 'Berhasil');
    }

    public function destroy(FaktorSuhu $faktor_suhu)
    {
        $faktor_suhu->delete();
        return redirect()->route('faktor-suhu.index')->with('success', 'Berhasil');
    }
}
