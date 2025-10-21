<?php

namespace Modules\OurInstructor\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\OurInstructor\Database\factories\InstructorFactory;

class Instructor extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): InstructorFactory
    {
        //return InstructorFactory::new();
    }
}
