<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\AlamatPengiriman;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Ambil cart aktif user
        $cart = Cart::where('user_id', $user->id)
            ->where('status_cart', 'cart')
            ->with('detail.produk')
            ->first();

        if (!$cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        // Ambil alamat pengiriman aktif
        $alamatAktif = AlamatPengiriman::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        return view('Cart.checkout', [
            'cart' => $cart,
            'alamatAktif' => $alamatAktif,
            'title' => 'Checkout'
        ]);
    }

    /**
     * Memproses checkout - YANG INI HARUS DIPERBAIKI!
     */
    public function process(Request $request)
    {
        // START LOGGING
        Log::info('==================================');
        Log::info('CHECKOUT PROCESS STARTED');
        Log::info('==================================');

        $user = $request->user();
        Log::info('User ID: ' . $user->id . ' - ' . $user->name);

        // 1. AMBIL CART AKTIF
        $cart = Cart::where('user_id', $user->id)
            ->where('status_cart', 'cart')
            ->with('detail.produk')
            ->first();

        if (!$cart) {
            Log::error('Cart tidak ditemukan untuk user: ' . $user->id);
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        Log::info('Cart ditemukan:');
        Log::info('- Cart ID: ' . $cart->id);
        Log::info('- Invoice: ' . $cart->no_invoice);
        Log::info('- Jumlah item: ' . $cart->detail->count());
        Log::info('- Subtotal: ' . $cart->subtotal);
        Log::info('- Total: ' . $cart->total);

        // 2. VALIDASI CART TIDAK KOSONG
        if ($cart->detail->count() == 0) {
            Log::warning('Cart kosong, tidak bisa checkout');
            return back()->with('error', 'Keranjang kosong, tidak bisa checkout');
        }

        // 3. AMBIL ALAMAT AKTIF
        $alamat = AlamatPengiriman::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        if (!$alamat) {
            Log::warning('Tidak ada alamat aktif untuk user: ' . $user->id);
            return back()->with('error', 'Alamat pengiriman belum dipilih');
        }

        Log::info('Alamat ditemukan:');
        Log::info('- Nama: ' . $alamat->nama_penerima);
        Log::info('- Alamat: ' . $alamat->alamat);

        try {
            // 4. GENERATE INVOICE NUMBER YANG UNIK
            $newInvoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(md5(time() . rand(1000, 9999)), 0, 8));
            
            // 5. BUAT ORDER BARU (INI YANG PALING PENTING!)
            Log::info('Membuat Order baru...');
            $order = Order::create([
                'cart_id' => $cart->id,
                'nama_penerima' => $alamat->nama_penerima,
                'no_tlp' => $alamat->no_tlp,
                'alamat' => $alamat->alamat,
                'provinsi' => $alamat->provinsi,
                'kota' => $alamat->kota,
                'kecamatan' => $alamat->kecamatan,
                'kelurahan' => $alamat->kelurahan,
                'kodepos' => $alamat->kodepos,
            ]);

            Log::info('✅ Order berhasil dibuat!');
            Log::info('- Order ID: ' . $order->id);
            Log::info('- Cart ID di Order: ' . $order->cart_id);

            // 6. UPDATE CART LAMA MENJADI CHECKOUT
            Log::info('Update cart lama menjadi checkout...');
            $cart->update([
                'status_cart' => 'checkout',
                'no_invoice' => $newInvoiceNumber, // Update invoice number juga
            ]);

            Log::info('✅ Cart berhasil diupdate ke checkout');

            // 7. BUAT CART BARU UNTUK TRANSAKSI BERIKUTNYA
            Log::info('Membuat cart baru untuk user...');
            $newCart = Cart::create([
                'user_id' => $user->id,
                'no_invoice' => 'CART-' . date('YmdHis') . '-' . rand(1000, 9999),
                'status_cart' => 'cart',
                'status_pembayaran' => 'belum',
                'status_pengiriman' => 'belum',
                'subtotal' => 0,
                'diskon' => 0,
                'ongkir' => 0,
                'total' => 0,
            ]);

            Log::info('✅ Cart baru berhasil dibuat: ID=' . $newCart->id);

            // 8. VERIFIKASI DATA
            $totalOrders = Order::whereHas('cart', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count();

            Log::info('==================================');
            Log::info('CHECKOUT PROCESS COMPLETED');
            Log::info('Total Orders untuk user ini: ' . $totalOrders);
            Log::info('==================================');

            return redirect()->route('transaksi.index')
                ->with('success', 'Pesanan berhasil dibuat! Invoice: ' . $newInvoiceNumber)
                ->with('invoice', $newInvoiceNumber);

        } catch (\Exception $e) {
            Log::error('❌ ERROR saat checkout: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }
}