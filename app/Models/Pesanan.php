<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['user_id', 'total', 'status'];

    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }
}


