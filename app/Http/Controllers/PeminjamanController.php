<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Barang;
use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('peminjam')->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::where('jumlah', '>', 0)->get();
        return view('peminjaman.create', compact('peminjams', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'barangs' => 'required|array',
            'barangs.*.barang_id' => 'required',
            'barangs.*.jumlah' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::create([
                'peminjam_id' => $request->peminjam_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'status_peminjaman' => 'dipinjam',
            ]);

            foreach ($request->barangs as $item) {
                $barang = Barang::findOrFail($item['barang_id']);
                
                if ($barang->jumlah < $item['jumlah']) {
                    throw new \Exception("Stok barang {$barang->nama} tidak mencukupi.");
                }

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                ]);

                $barang->decrement('jumlah', $item['jumlah']);
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load('detailPeminjamans.barang', 'peminjam');
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        // Logic for return (pengembalian)
        if ($peminjaman->status_peminjaman === 'dipinjam') {
            DB::transaction(function () use ($peminjaman) {
                $peminjaman->update([
                    'status_peminjaman' => 'kembali',
                    'tanggal_kembali' => now(),
                ]);

                foreach ($peminjaman->detailPeminjamans as $detail) {
                    $detail->barang->increment('jumlah', $detail->jumlah);
                }
            });

            return redirect()->route('peminjaman.index')->with('success', 'Barang telah dikembalikan');
        }

        return redirect()->route('peminjaman.index')->with('error', 'Status peminjaman tidak valid');
    }
}
