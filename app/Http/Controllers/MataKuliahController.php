<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = MataKuliah::all();
        return view('IndexMataKuliah', compact('matakuliahs'));
    }

    public function create()
    {
        return view('createMataKuliah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:matakuliah,kode',
            'nama_matakuliah' => 'required|string'
        ]); 

        MataKuliah::create([
            'kode' => $request->input('kode'),
            'nama_matakuliah' => $request->input('nama_matakuliah')
        ]);

        return redirect()->route('matakuliah.index')->with('success', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        return view('editMataKuliah', compact('matakuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required|unique:matakuliah,kode,' . $id,
            'nama_matakuliah' => 'required|string',
        ]);

        $matakuliah = MataKuliah::findOrFail($id);

        $matakuliah->update([
            'kode' => $request->kode,
            'nama_matakuliah' => $request->nama_matakuliah,
        ]);

        return redirect()->route('matakuliah.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')->with('success', 'Data berhasil dihapus!');
    }
}
