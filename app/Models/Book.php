<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Book extends Model
{
    use HasFactory;

    public function category()
    {
        // Buku ini "dimiliki oleh" (belongsTo) satu Kategori
        return $this->belongsTo(Category::class);
    }
}
