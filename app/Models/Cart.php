<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','no_invoice','status_cart','status_pembayaran','status_pengiriman',
        'no_resi','ekspedisi','subtotal','diskon', 'ongkir','total'
    ];

    public function detail()
    {
        return $this->hasMany(CartDetail::class, 'cart_id');
    }

    // Ambil atau buat cart aktif user
    public static function getActiveCart($userId)
    {
        return self::firstOrCreate(
            [
                'user_id' => $userId,
                'status_cart' => 'cart'
            ],
            [
                'no_invoice' => 'INV-' . date('YmdHis'),
                'status_pembayaran' => 'belum',
                'status_pengiriman' => 'belum',
                'subtotal' => 0,
                'ongkir' => 0,
                'total' => 0
            ]
        );
    }

    // Refresh subtotal & total
    public function refreshCart()
    {
        $this->subtotal = $this->detail()->sum('subtotal');
        $this->total = $this->subtotal + $this->ongkir;
        $this->save();
    }

    // Tambah produk ke cart
    public function addProduk($produk, $qty = 1)
    {
        $detail = $this->detail()->where('produk_id', $produk->id)->first();

        if ($detail) {
            $detail->qty += $qty;
            $detail->subtotal = $detail->qty * $produk->harga;
            $detail->save();
        } else {
            $this->detail()->create([
                'produk_id' => $produk->id,
                'qty' => $qty,
                'harga' => $produk->harga,
                'subtotal' => $qty * $produk->harga,
            ]);
        }

        $this->refreshCart();
    }
}
