<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = ['name', 'location', 'desc'];
    /** @use HasFactory<\Database\Factories\SchoolFactory> */
    use HasFactory;

    public function student(){
        return $this->hasMany(Student::class);
    }
}
