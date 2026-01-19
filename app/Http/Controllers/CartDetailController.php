<?php

namespace App\Http\Controllers;

use App\Models\CartDetail;
use App\Models\Produk;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartDetailController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'nullable|integer|min:1'
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $qty = $request->qty ?? 1;

        $cart = Cart::getActiveCart($request->user()->id);
        $cart->addProduk($produk, $qty);

        return redirect()->route('cart.index')
            ->with('success', "{$produk->nama_produk} berhasil ditambahkan ke cart.");
    }

    public function update(Request $request, $id)
    {
        $detail = CartDetail::findOrFail($id);
        $param = $request->param;

        if ($param === 'tambah') {
            $detail->updateDetail($detail->qty + 1);
        }

        if ($param === 'kurang' && $detail->qty > 1) {
            $detail->updateDetail($detail->qty - 1);
        }

        $detail->cart->refreshCart();

        return back()->with('success', 'Item berhasil diperbarui');
    }

    public function destroy($id)
    {
        $detail = CartDetail::findOrFail($id);
        $cart = $detail->cart;

        $detail->delete();
        $cart->refreshCart();

        return back()->with('success', 'Item berhasil dihapus');
    }
}
