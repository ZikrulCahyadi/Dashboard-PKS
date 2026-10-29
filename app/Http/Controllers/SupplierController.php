<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $data = Supplier::paginate(10);
        return view('master.supplier.index', compact('data'));
    }

    public function create()
    {
        return view('master.supplier.form', ['item' => new Supplier()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:suppliers',
            'nama' => 'required',
            'kategori' => 'required|in:Inti,Plasma,Luar',
        ]);
        Supplier::create($validated);
        return redirect()->route('supplier.index')->with('success', 'Berhasil');
    }

    public function edit(Supplier $supplier)
    {
        return view('master.supplier.form', ['item' => $supplier]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:suppliers,kode,' . $supplier->id,
            'nama' => 'required',
            'kategori' => 'required|in:Inti,Plasma,Luar',
        ]);
        $supplier->update($validated);
        return redirect()->route('supplier.index')->with('success', 'Berhasil');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Berhasil');
    }
}
