<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'grade', 'info', 'school_id'];
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    public function school(){
        return $this->belongsTo(School::class);
    }

}
