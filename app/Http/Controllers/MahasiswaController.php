<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('IndexMahasiswa', ['mahasiswas' => Mahasiswa::all(), 'matakuliahs' => MataKuliah::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('createMahasiswa');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'NIM' => 'required|unique:mahasiswa,NIM',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date_format:d-m-Y',
            'jurusan' => 'required|string',
            'angkatan' => 'required|string',
        ]); 

        $data = Mahasiswa::create([
            'name' => $request->name,
            'NIM' => $request->NIM,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jurusan' => $request->jurusan,
            'angkatan' => $request->angkatan
        ]);

        return redirect()->route('mahasiswa.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'NIM' => 'required|unique:mahasiswa,NIM,' . $id,
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date_format:d-m-Y',
            'jurusan' => 'required|string',
            'angkatan' => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);

        $data = $request->all();

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!'); 
    }

    public function updateStatus(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->keterangan = $request->keterangan;
        $mhs->save();

        return response()->json(['success' => true]);
    }
}
