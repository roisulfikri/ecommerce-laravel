<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\History;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    // Halaman utama user (daftar produk)
    public function index()
    {
        $products = Product::all();
        return view('pages.user.index', compact('products'));
    }

    // Halaman riwayat pembelian user
    public function history($id)
    {
        $data = History::with('product')
            ->where('user_id', $id)
            ->get();

        return view('pages.user.history', compact('data'));
    }

    // Detail dari riwayat pembelian
    public function detail_history($id)
    {
        $data = History::with('product')->findOrFail($id);
        return view('pages.user.history-detail', compact('data'));
    }

    // Detail produk sebelum dibeli
    public function detail($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.user.detail', compact('product'));
    }

    // Proses pembelian produk oleh user
    public function purchase($productId, $userId)
    {
        $product = Product::findOrFail($productId);
        $user = User::findOrFail($userId);

        // Cek apakah user memiliki cukup point
        if ($user->point >= $product->price) {
            // Kurangi point user
            $user->update([
                'point' => $user->point - $product->price,
            ]);

            // Simpan riwayat pembelian
            History::create([
                'user_id'     => $userId,
                'product_id'  => $productId,
                'total_harga' => $product->price,
            ]);

            Alert::success('Berhasil!', 'Produk berhasil dibeli dengan harga ' . $product->price . ' points');
            return redirect()->route('user.history', $userId);
        } else {
            Alert::error('Gagal!', 'Point anda tidak cukup!');
            return redirect()->back();
        }
    }
}
