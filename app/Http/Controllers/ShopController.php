<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    // Menampilkan halaman utama dengan katalog produk asli dari DB
    public function index()
    {
        $products = Product::all();
        return view('pages.home', compact('products'));
    }

    // Menampilkan halaman keranjang belanja
    public function cart()
    {
        return view('pages.cart');
    }

    // Logika Transaksi Bayar / Checkout (Mengurangi Stok & Mencatat Order)
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Cari produk berdasarkan ID yang dikirim form modal pembayaran
        $product = Product::findOrFail($request->product_id);

        // Validasi ketersediaan stok
        if ($product->stock < $request->quantity) {
            return redirect('/')->with('error', 'Transaksi gagal! Stok barang tidak mencukupi.');
        }

        // 1. Kurangi stok produk secara real-time
        $product->stock -= $request->quantity;
        $product->save();

        // 2. Hitung total harga transaksi
        $totalPrice = $product->price * $request->quantity;

        // 3. Catat data transaksi ke tabel orders
        Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'Paid', // Langsung berstatus lunas karena ceritanya modal bayar di-klik sukses
        ]);

        return redirect('/')->with('success', 'Pembayaran berhasil! Transaksi Anda telah dicatat dan stok produk telah diperbarui.');
    }
}
