<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\AlamatPengiriman;
use App\Models\Order;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role == 'admin') {
            $itemorder = Order::with('cart')
                ->whereHas('cart', function ($q) {
                    $q->where('status_cart', 'checkout');
                })
                ->latest()
                ->paginate(20);
        } else {
            $itemorder = Order::with('cart')
                ->whereHas('cart', function ($q) use ($user) {
                    $q->where('status_cart', 'checkout')
                    ->where('user_id', $user->id);
                })
                ->latest()
                ->paginate(20);
        }

        return view('transaksi.index', [
            'title' => 'Data Transaksi',
            'itemorder' => $itemorder,
            'itemuser' => $user
        ])->with('no', ($request->input('page', 1) - 1) * 20);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)
            ->where('status_cart', 'cart')
            ->first();

        if (!$cart || $cart->detail->count() == 0) {
            return back()->with('error', 'Keranjang kosong');
        }

        $alamat = AlamatPengiriman::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        if (!$alamat) {
            return back()->with('error', 'Alamat belum diisi');
        }

        Order::create([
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

        $cart->update([
            'status_cart' => 'checkout'
        ]);

        Cart::create([
            'user_id' => $user->id,
            'no_invoice' => 'INV-' . date('YmdHis'),
            'status_cart' => 'cart',
            'status_pembayaran' => 'belum',
            'status_pengiriman' => 'belum',
            'subtotal' => 0,
            'diskon' => 0,
            'ongkir' => 0,
            'total' => 0,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Order berhasil dibuat');
    }


    public function show(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::with('cart.detail.produk')->findOrFail($id);

        if ($user->role !== 'admin' && $order->cart->user_id !== $user->id) {
            abort(403);
        }

        return view('transaksi.show', [
            'title' => 'Detail Transaksi',
            'itemorder' => $order
        ]);
    }

    // Ganti parameter $id dengan model binding
    public function edit(Order $transaksi)
    {
        $user = auth()->user();
        
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        return view('transaksi.edit', [
            'title' => 'Edit Transaksi',
            'itemorder' => $transaksi
        ]);
    }

    public function update(Request $request, Order $transaksi)
    {
        $user = auth()->user();
        
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        $cart = $transaksi->cart;
        
        // Validasi input
        $request->validate([
            'diskon' => 'numeric|min:0',
            'ongkir' => 'numeric|min:0',
            'no_resi' => 'nullable|string',
            'ekspedisi' => 'nullable|string',
            'status_pembayaran' => 'required|in:belum,dibayar,diterima',
            'status_pengiriman' => 'required|in:belum,dikirim,diterima',
        ]);
        
        // DEBUG: Tambahkan log
        \Log::info('Updating cart ID: ' . $cart->id);
        \Log::info('Data:', $request->all());
        
        // Hitung total
        $subtotal = $cart->subtotal;
        $diskon = $request->diskon ?? 0;
        $ongkir = $request->ongkir ?? 0;
        $total = $subtotal - $diskon + $ongkir;
        
        // Update dengan array
        $updateData = [
            'diskon' => $diskon,
            'ongkir' => $ongkir,
            'total' => $total,
            'no_resi' => $request->no_resi,
            'ekspedisi' => $request->ekspedisi,
            'status_pembayaran' => $request->status_pembayaran,
            'status_pengiriman' => $request->status_pengiriman,
        ];
        
        \Log::info('Update data:', $updateData);
        
        // Update cart
        $updated = $cart->update($updateData);
        
        \Log::info('Update result: ' . ($updated ? 'true' : 'false'));
        
        // Jika ingin lebih aman, gunakan save() dengan fill()
        /*
        $cart->fill($updateData);
        $saved = $cart->save();
        \Log::info('Save result: ' . ($saved ? 'true' : 'false'));
        */
        
        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui');
    }
}
