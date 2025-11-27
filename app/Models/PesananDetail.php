<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PesananDetail extends Model
{
    protected $appends = ['sub_total'];

    public function produk()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
    public function pesanan()
    {
        return $this->belongsTo('App\Pesanan', 'pesanan_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getSubTotalAttribute()
    {
        return $this->attributes['Sub_total'];
    }
}
