<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('datamahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
    Mahasiswa::create([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'prodi' => $request->prodi,
        'email' => $request->email,
        'nohp' => $request->nohp,
        'foto' => null,
    ]);

    return redirect()->route('mahasiswa')
        ->with('success', 'Data Berhasil Ditambahkan');
    }

    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tambahmahasiswa', compact('data'));
    }

    public function updateMahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->update($request->only([
            'nama', 'nim', 'prodi', 'email', 'nohp'
        ]));

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Diupdate');
    }

    public function hapusmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Dihapus');
    }
}
