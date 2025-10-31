<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'matakuliah_id' => 'required',
            'absensi' => 'required|array'
        ]);

        foreach ($request->absensi as $mahasiswa_id => $status) {
            Absensi::create([
                'mahasiswa_id' => $mahasiswa_id,
                'matakuliah_id' => $request->matakuliah_id,
                'tanggal_absensi' => $request->tanggal,
                'status_absen' => $status
            ]);
        }

        return response()->json(['success' => true]);
    }
}
