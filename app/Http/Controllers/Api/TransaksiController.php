<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('api')->user();

        if ($user->isAdmin()) {
            $query = Transaksi::with('user')->orderBy('tanggal', 'desc');
        } else {
            $query = Transaksi::where('user_id', $user->id)->orderBy('tanggal', 'desc');
        }

        if ($request->filled('user_id') && $user->isAdmin()) {
            $query->where('user_id', $request->user_id);
            $pemasukan = Transaksi::where('user_id', $request->user_id)->where('tipe', 'pemasukan')->sum('jumlah');
            $pengeluaran = Transaksi::where('user_id', $request->user_id)->where('tipe', 'pengeluaran')->sum('jumlah');
        } else if ($user->isAdmin()) {
            $pemasukan = Transaksi::where('tipe', 'pemasukan')->sum('jumlah');
            $pengeluaran = Transaksi::where('tipe', 'pengeluaran')->sum('jumlah');
        } else {
            $pemasukan = Transaksi::where('user_id', $user->id)->where('tipe', 'pemasukan')->sum('jumlah');
            $pengeluaran = Transaksi::where('user_id', $user->id)->where('tipe', 'pengeluaran')->sum('jumlah');
        }

        $transaksi = $query->get();
        $users = $user->isAdmin() ? User::select('id','name','email')->get() : null;

        return response()->json([
            'transaksi' => $transaksi,
            'ringkasan' => [
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo' => $pemasukan - $pengeluaran,
            ],
            'users' => $users,
            'is_admin' => $user->isAdmin(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::guard('api')->user();

        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $userId = ($user->isAdmin() && $request->filled('user_id'))
            ? $request->user_id
            : $user->id;

        $transaksi = Transaksi::create([
            'user_id' => $userId,
            'judul' => $request->judul,
            'jumlah' => $request->jumlah,
            'tipe' => $request->tipe,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
            'catatan' => $request->catatan,
        ]);

        return response()->json(['message' => 'Transaksi berhasil ditambahkan', 'data' => $transaksi], 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::guard('api')->user();

        $query = $user->isAdmin()
            ? Transaksi::query()
            : Transaksi::where('user_id', $user->id);

        $transaksi = $query->findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        $transaksi->update($request->only(['judul','jumlah','tipe','kategori','tanggal','catatan']));

        return response()->json(['message' => 'Transaksi berhasil diperbarui', 'data' => $transaksi]);
    }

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

    public function userList()
    {
        if (!Auth::guard('api')->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return response()->json(User::withCount('transaksis')->get());
    }
}