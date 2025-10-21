<?php

namespace Modules\Course\app\Models;

use App\Models\Course;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Course\Database\factories\LiveClassFactory;

class LiveClass extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function course()
{
    return $this->belongsTo(Course::class);
}
    
    protected static function newFactory(): LiveClassFactory
    {
        //return LiveClassFactory::new();
    }
}
