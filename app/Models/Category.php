<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'name', 
        'division', 
        'total_items', 
        'presence'
    ];

    // Relasi ke Item (Satu kategori punya banyak barang)
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}