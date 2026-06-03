<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Product extends Model
{
 use HasFactory;
 
 protected $fillable = [
     'category_id',
     'code',
     'code',
     'name',
     'brand',
     'price',
     'stock',
     'minimum_stock',
 ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
