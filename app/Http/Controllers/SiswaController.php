<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::orderBy('no_absen')->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_absen' => 'required|unique:siswa',
            'nisn' => 'required|digits_between:4,20' // opsional biar rapi
        ]);

        // 🔥 langsung simpan tanpa manipulasi
        Siswa::create([
            'nama' => $request->nama,
            'no_absen' => $request->no_absen,
            'nisn' => $request->nisn
        ]);

        return redirect()->route('siswa.index')
                         ->with('success','Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'no_absen' => 'required|unique:siswa,no_absen,' . $id,
            'nisn' => 'required|digits_between:4,20'
        ]);

        // 🔥 langsung update tanpa tambahan 0
        $siswa->update([
            'nama' => $request->nama,
            'no_absen' => $request->no_absen,
            'nisn' => $request->nisn
        ]);

        return redirect()->route('siswa.index')
                         ->with('success','Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        Siswa::destroy($id);
        return back()->with('success','Data berhasil dihapus!');
    }
}