<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // TAMPILKAN DATA + FORM TAMBAH
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('tambah', compact('mahasiswas'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required',
            'nim'     => 'required|unique:mahasiswas,nim',
            'email'   => 'required|email|unique:mahasiswas,email',
            'jurusan' => 'required',
        ]);

        Mahasiswa::create($request->only([
            'nama', 'nim', 'email', 'jurusan'
        ]));

        return back()->with('pesan', 'Data Berhasil Disimpan!');
    }

    // FORM EDIT
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // UPDATE DATA
   public function update(Request $request, $id)
{
    $request->validate([
        'nama'    => 'required',
        'nim'     => 'required|unique:mahasiswas,nim,' . $id,
        'email'   => 'required|email|unique:mahasiswas,email,' . $id,
        'jurusan' => 'required',
    ]);

    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->update([
        'nama'    => $request->nama,
        'nim'     => $request->nim,
        'email'   => $request->email,
        'jurusan' => $request->jurusan
    ]);

    return redirect('/tambah')->with('pesan', 'Data Berhasil Diupdate!');
}
    // HAPUS DATA
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return back()->with('pesan', 'Data Berhasil Dihapus!');
    }
}

