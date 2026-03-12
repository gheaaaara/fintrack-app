<?php
// app/Http/Controllers/Api/TransaksiController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // GET /api/transaksi
    public function index(Request $request)
    {
        $query = Transaksi::where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $transaksi = $query->get();

        // Ringkasan
        $pemasukan   = Transaksi::where('user_id', Auth::id())->where('tipe', 'pemasukan')->sum('jumlah');
        $pengeluaran = Transaksi::where('user_id', Auth::id())->where('tipe', 'pengeluaran')->sum('jumlah');

        return response()->json([
            'transaksi'   => $transaksi,
            'ringkasan'   => [
                'pemasukan'   => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo'       => $pemasukan - $pengeluaran,
            ],
        ]);
    }

    // POST /api/transaksi
    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'jumlah'   => 'required|numeric|min:0',
            'tipe'     => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal'  => 'required|date',
            'catatan'  => 'nullable|string',
        ]);

        $transaksi = Transaksi::create([
            'user_id'  => Auth::id(),
            'judul'    => $request->judul,
            'jumlah'   => $request->jumlah,
            'tipe'     => $request->tipe,
            'kategori' => $request->kategori,
            'tanggal'  => $request->tanggal,
            'catatan'  => $request->catatan,
        ]);

        return response()->json(['message' => 'Transaksi berhasil ditambahkan', 'data' => $transaksi], 201);
    }

    // PUT /api/transaksi/{id}
    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'judul'    => 'required|string|max:255',
            'jumlah'   => 'required|numeric|min:0',
            'tipe'     => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal'  => 'required|date',
            'catatan'  => 'nullable|string',
        ]);

        $transaksi->update($request->all());

        return response()->json(['message' => 'Transaksi berhasil diperbarui', 'data' => $transaksi]);
    }

    // DELETE /api/transaksi/{id}
    public function destroy($id)
    {
        $transaksi = Transaksi::where('user_id', Auth::id())->findOrFail($id);
        $transaksi->delete();

        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }
}
