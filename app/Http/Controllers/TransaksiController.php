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
        return response()->json(['test' => $request->user_id]);
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $query = Transaksi::with('user')->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc');
        if ($isAdmin) {
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
                $pemasukan = Transaksi::where('user_id', $request->user_id)->where('tipe', 'pemasukan')->sum('jumlah');
                $pengeluaran = Transaksi::where('user_id', $request->user_id)->where('tipe', 'pengeluaran')->sum('jumlah');
            } else {
                $pemasukan = Transaksi::where('tipe', 'pemasukan')->sum('jumlah');
                $pengeluaran = Transaksi::where('tipe', 'pengeluaran')->sum('jumlah');
            }
        } else {
            $query->where('user_id', $user->id);
            $pemasukan = Transaksi::where('user_id', $user->id)->where('tipe', 'pemasukan')->sum('jumlah');
            $pengeluaran = Transaksi::where('user_id', $user->id)->where('tipe', 'pengeluaran')->sum('jumlah');
        }
        $transaksi = $query->get();
        $users = $isAdmin ? User::select('id', 'name', 'email')->get() : [];
        return response()->json([
            'transaksi' => $transaksi,
            'ringkasan' => [
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo' => $pemasukan - $pengeluaran,
            ],
            'users' => $users,
            'is_admin' => $isAdmin,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
        ]);
        $transaksi = Transaksi::create([
            'user_id' => Auth::id(),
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
        $user = Auth::user();
        if ($user->role === 'admin') {
            $transaksi = Transaksi::findOrFail($id);
        } else {
            $transaksi = Transaksi::where('user_id', $user->id)->findOrFail($id);
        }
        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
        ]);
        $transaksi->update($request->all());
        return response()->json(['message' => 'Transaksi berhasil diperbarui', 'data' => $transaksi]);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $transaksi = Transaksi::findOrFail($id);
        } else {
            $transaksi = Transaksi::where('user_id', $user->id)->findOrFail($id);
        }
        $transaksi->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }

    public function userList()
    {
        $users = User::select('id', 'name', 'email')->get();
        return response()->json($users);
    }
}