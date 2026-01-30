<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Produk extends Model
{
    protected $fillable = ['title', 'harga', 'kategori', 'deskripsi', 'gambar', 'thumbnail'];
    
    // Cast gambar ke array
    protected $casts = [
        'gambar' => 'array',
        'harga' => 'integer',
    ];
    
    // Accessor untuk kompatibilitas
    protected function gambar(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (is_array(json_decode($value, true))) {
                    return json_decode($value, true);
                }
                return $value ? [$value] : [];
            },
            set: fn ($value) => is_array($value) ? json_encode($value) : json_encode([$value])
        );
    }
    
    // Method untuk mendapatkan gambar utama
    public function getGambarUtamaAttribute()
    {
        $gambar = $this->gambar;
        return !empty($gambar) ? $gambar[0] : null;
    }
    
    // Format harga
    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}