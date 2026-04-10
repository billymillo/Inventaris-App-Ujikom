<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'category_id', 
        'total', 
        'repair', 
        'lending', 
        'total_lending', 
        'presence'
    ];

    // Relasi balik ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Lending (Satu barang bisa dipinjam berkali-kali)
    public function lendings()
    {
        return $this->hasMany(Lending::class);
    }
}