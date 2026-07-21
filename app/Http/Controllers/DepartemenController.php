<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemens = Departemen::all();
        return view('departemen.index', compact('departemens'));
    }

    public function create()
    {
        return view('departemen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:departemens',
            'nama' => 'required',
        ]);

        Departemen::create($request->all());

        return redirect()->route('departemen.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function show(Departemen $departemen)
    {
        //
    }

    public function edit(Departemen $departemen)
    {
        return view('departemen.edit', compact('departemen'));
    }

    public function update(Request $request, Departemen $departemen)
    {
        $request->validate([
            'kode' => 'required|unique:departemens,kode,' . $departemen->id,
            'nama' => 'required',
        ]);

        $departemen->update($request->all());

        return redirect()->route('departemen.index')
            ->with('success', 'Data berhasil diubah');
    }

    public function destroy(Departemen $departemen)
    {
        $departemen->delete();

        return redirect()->route('departemen.index')
            ->with('success', 'Data berhasil dihapus');
    }
}