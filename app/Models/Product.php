<?php

namespace App\Models;

use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    public function pesanan_detail()
    {
        return $this->hasMany('App\PesananDetail', 'produk_id', 'id');
    }

    use HasFactory;
    protected $guarded = ['id'];
}
