<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'price',
        'quantity',
        'image',
        'description',
        'status',
    ];
    
    public function category(){
        return $this->belongsTo(Catgories::class);
    }

    public function stockIns(){
        return $this->hasMany(Stockin::class);
    }

    public function stockouts(){
        return $this->hasMany(Stockout::class);
    }
}
