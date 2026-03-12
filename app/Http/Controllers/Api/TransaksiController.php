<?php
// app/Http/Controllers/Api/TransaksiController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // GET /api/transaksi
    public function index(Request $request)
    {
        $user = Auth::guard('api')->user();

        if ($user->isAdmin()) {
            // Admin: lihat semua transaksi semua user
            $query = Transaksi::with('user')->orderBy('tanggal', 'desc');
        } else {
            // User biasa: hanya transaksi sendiri
            $query = Transaksi::where('user_id', $user->id)->orderBy('tanggal', 'desc');
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        if ($request->filled('user_id') && $user->isAdmin()) {
            $query->where('user_id', $request->user_id);
        }

        $transaksi = $query->get();

        // Ringkasan berdasarkan scope
        $baseQuery = $user->isAdmin()
            ? Transaksi::query()
            : Transaksi::where('user_id', $user->id);

        $pemasukan   = (clone $baseQuery)->where('tipe', 'pemasukan')->sum('jumlah');
        $pengeluaran = (clone $baseQuery)->where('tipe', 'pengeluaran')->sum('jumlah');

        // Admin: daftar semua user untuk filter
        $users = $user->isAdmin() ? User::select('id','name','email')->get() : null;

        return response()->json([
            'transaksi' => $transaksi,
            'ringkasan' => [
                'pemasukan'   => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo'       => $pemasukan - $pengeluaran,
            ],
            'users' => $users,
            'is_admin' => $user->isAdmin(),
        ]);
    }

    // POST /api/transaksi
    public function store(Request $request)
    {
        $user = Auth::guard('api')->user();

        $request->validate([
            'judul'    => 'required|string|max:255',
            'jumlah'   => 'required|numeric|min:0',
            'tipe'     => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal'  => 'required|date',
            'catatan'  => 'nullable|string',
            'user_id'  => 'nullable|exists:users,id',
        ]);

        // Admin bisa pilih user_id, user biasa pakai id sendiri
        $userId = ($user->isAdmin() && $request->filled('user_id'))
            ? $request->user_id
            : $user->id;

        $transaksi = Transaksi::create([
            'user_id'  => $userId,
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
        $user = Auth::guard('api')->user();

        // Admin bisa edit semua, user hanya miliknya
        $query = $user->isAdmin()
            ? Transaksi::query()
            : Transaksi::where('user_id', $user->id);

        $transaksi = $query->findOrFail($id);

        $request->validate([
            'judul'    => 'required|string|max:255',
            'jumlah'   => 'required|numeric|min:0',
            'tipe'     => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal'  => 'required|date',
            'catatan'  => 'nullable|string',
        ]);

        $transaksi->update($request->only(['judul','jumlah','tipe','kategori','tanggal','catatan']));

        return response()->json(['message' => 'Transaksi berhasil diperbarui', 'data' => $transaksi]);
    }

    // DELETE /api/transaksi/{id}
    public function destroy($id)
    {
        $user = Auth::guard('api')->user();

        $query = $user->isAdmin()
            ? Transaksi::query()
            : Transaksi::where('user_id', $user->id);

        $transaksi = $query->findOrFail($id);
        $transaksi->delete();

        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }

    // GET /api/admin/users — daftar semua user (admin only)
    public function userList()
    {
        if (!Auth::guard('api')->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return response()->json(User::withCount('transaksis')->get());
    }
}
