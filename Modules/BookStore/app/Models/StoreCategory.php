<?php

namespace Modules\BookStore\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BookStore\Database\factories\StoreCategoryFactory;

class StoreCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function products()
    {
        return $this->hasMany(StoreProduct::class, 'category');
    }

    protected static function newFactory(): StoreCategoryFactory
    {
        //return StoreCategoryFactory::new();
    }
}
