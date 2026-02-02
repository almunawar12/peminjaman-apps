<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index()
    {
        $peminjams = Peminjam::all();
        return view('peminjam.index', compact('peminjams'));
    }

    public function create()
    {
        return view('peminjam.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required',
            'kode_peminjam' => 'required|unique:peminjams',
            'alamat' => 'required',
        ]);

        Peminjam::create($request->all());

        return redirect()->route('peminjam.index')->with('success', 'Peminjam berhasil ditambahkan');
    }

    public function edit(Peminjam $peminjam)
    {
        return view('peminjam.edit', compact('peminjam'));
    }

    public function update(Request $request, Peminjam $peminjam)
    {
        $request->validate([
            'nama_peminjam' => 'required',
            'kode_peminjam' => 'required|unique:peminjams,kode_peminjam,' . $peminjam->id,
            'alamat' => 'required',
        ]);

        $peminjam->update($request->all());

        return redirect()->route('peminjam.index')->with('success', 'Peminjam berhasil diupdate');
    }

    public function destroy(Peminjam $peminjam)
    {
        $peminjam->delete();
        return redirect()->route('peminjam.index')->with('success', 'Peminjam berhasil dihapus');
    }
}
