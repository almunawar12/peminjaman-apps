<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with(['kategori', 'ruang', 'user'])->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = \App\Models\Kategori::all();
        $ruangs = \App\Models\Ruang::all();
        return view('barang.create', compact('kategoris', 'ruangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kondisi' => 'required',
            'jumlah' => 'required|numeric',
            'kode_barang' => 'required|unique:barangs',
            'kategori_id' => 'required',
            'ruang_id' => 'required',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        $kategoris = \App\Models\Kategori::all();
        $ruangs = \App\Models\Ruang::all();
        return view('barang.edit', compact('barang', 'kategoris', 'ruangs'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama' => 'required',
            'kondisi' => 'required',
            'jumlah' => 'required|numeric',
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'kategori_id' => 'required',
            'ruang_id' => 'required',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
