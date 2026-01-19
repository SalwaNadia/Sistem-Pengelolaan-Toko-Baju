<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Produk;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'slug_kategori',
        'deskripsi_kategori',
        'status',
        'foto',
        'user_id',
    ];

    // user yang membuat kategori
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // RELASI PENTING (INI YANG KEMARIN HILANG)
    public function produks()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}
