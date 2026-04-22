<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;
    protected $fillable = [
        'id_produk',
        'id_user',
        'nama_produk',
        'kode_produk',
        'stok',
        'harga'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
