<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartDetail extends Model
{
    use HasFactory;

    protected $table = 'cart_details';

    protected $fillable = [
        'produk_id',
        'cart_id',
        'qty',
        'harga',
        'subtotal',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Update qty dan subtotal
    public function updateDetail($qty)
    {
        $this->qty = $qty;
        $this->subtotal = $this->qty * $this->harga;
        $this->save();
    }

    // Buat cart detail baru
    public static function createDetail($cartId, $produk, $qty = 1)
    {
        return self::create([
            'cart_id' => $cartId,
            'produk_id' => $produk->id,
            'qty' => $qty,
            'harga' => $produk->harga,
            'subtotal' => $qty * $produk->harga
        ]);
    }
}
