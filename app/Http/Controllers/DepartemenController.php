<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemens = Departemen::latest()->get();

        return view('departemen.index', compact('departemens'));
    }

    public function create()
    {
        return view('departemen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:departemens,kode',
            'nama' => 'required|max:100',
            'keterangan' => 'nullable',
        ]);

        Departemen::create($data);

        return redirect()
            ->route('admin.departemen.index')
            ->with('success', 'Data departemen berhasil disimpan.');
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
        $data = $request->validate([
            'kode' => 'required|unique:departemens,kode,' . $departemen->id,
            'nama' => 'required|max:100',
            'keterangan' => 'nullable',
        ]);

        $departemen->update($data);

        return redirect()
            ->route('admin.departemen.index')
            ->with('success', 'Data departemen berhasil diubah.');
    }

    public function destroy(Departemen $departemen)
    {
        $departemen->delete();

        return redirect()
            ->route('admin.departemen.index')
            ->with('success', 'Data departemen berhasil dihapus.');
    }
}