<?php

namespace Modules\BookStore\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BookStore\Database\factories\MyOrderFactory;

class MyOrder extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function product()
    {
        return $this->belongsTo(StoreProduct::class, 'product_id');
    }
    
    protected static function newFactory(): MyOrderFactory
    {
        //return MyOrderFactory::new();
    }
}
