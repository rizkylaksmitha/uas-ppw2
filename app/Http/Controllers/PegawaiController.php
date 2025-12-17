<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $data = Pegawai::with('pekerjaan')->paginate(5);
        $jumlahPegawai = Pegawai::count(); 
        
        return view('pegawai.index', compact('data', 'jumlahPegawai'));
    }

    public function create()
    {
        $pekerjaans = Pekerjaan::all();
        return view('pegawai.add', compact('pekerjaans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pekerjaan_id' => 'required',
            'deskripsi' => 'required',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = Pegawai::findOrFail($id);
        $pekerjaans = Pekerjaan::all();
        
        return view('pegawai.edit', compact('data', 'pekerjaans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'pekerjaan_id' => 'required',
            'deskripsi' => 'required',
        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil dihapus!');
    }
}