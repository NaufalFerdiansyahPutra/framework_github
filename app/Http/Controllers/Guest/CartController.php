<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('guest.cart.index', compact('cart'));
    }

    // Menambah produk ke keranjang
    public function add($id)
    {
        $produk = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "produk_id" => $produk->produk_id,
                "name" => $produk->nama_produk,
                "quantity" => 1,
                "price" => $produk->harga,
                "image" => $produk->foto_produk
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil masuk keranjang!');
    }

    // Menghapus item dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }

    // Proses Checkout (Pindah dari Session ke Database)
    public function checkout(Request $request)
    {
        $cart = session()->get('cart');

        if (!$cart) {
            return redirect()->route('guest.umkm.index')->with('error', 'Keranjang Anda kosong!');
        }

        // Gunakan Transaction agar data aman (jika satu gagal, semua batal)
        DB::transaction(function () use ($cart) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Cari atau Buat Warga berdasarkan User Login (sesuai sql.sql)
            $warga = Warga::firstOrCreate(
                ['email' => Auth::user()->email],
                [
                    'no_ktp'        => Str::padLeft((string) Auth::id(), 16, '0'),
                    'nama'          => Auth::user()->first_name,
                    'jenis_kelamin' => 'Laki-laki',
                    'agama'         => 'Islam',
                ]
            );

            // 1. Simpan ke tabel pesanans
            $pesanan = Pesanan::create([
                'nomor_pesanan' => 'INV-' . strtoupper(Str::random(10)),
                'warga_id'      => $warga->warga_id,
                'total'         => $total,
                'status'        => 'baru'
            ]);

            // 2. Simpan setiap item ke detail_pesanans
            foreach ($cart as $id => $details) {
                DetailPesanan::create([
                    'pesanan_id'   => $pesanan->pesanan_id,
                    'produk_id'    => $id,
                    'qty'          => $details['quantity'],
                    'harga_satuan' => $details['price'],
                    'subtotal'     => $details['price'] * $details['quantity']
                ]);
            }
        });

        // 3. Kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('guest.orders.history')->with('success', 'Checkout berhasil! Pesanan Anda sedang diproses.');
    }

    // Menampilkan riwayat pesanan user
    public function history()
    {
        // Cari Warga user saat ini
        $warga = Warga::where('email', Auth::user()->email)->first();

        if(!$warga) {
            $pesanans = collect([]);
        } else {
            // Mengambil pesanan milik warga yang login
            $pesanans = Pesanan::where('warga_id', $warga->warga_id)
                        ->with('detailPesanan.produk') 
                        ->orderBy('created_at', 'desc')
                        ->get();
        }

        return view('guest.cart.history', compact('pesanans'));
    }
}