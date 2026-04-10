<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id', 
        'total', 
        'borrower', 
        'description', 
        'status', 
        'edited_by', 
        'presence'
    ];

    // Relasi balik ke Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}