<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stockout extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'customer_id',
        'quantity',
        'date',
        'note',
    ];
    public function product(){
      return $this->belongsTo(Product::class);
    }

    public function customer(){
        return $this->belongsTo(Customers::class);
    }
}
