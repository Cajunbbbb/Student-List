<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    // This is the part that fixes your error.
    // We are listing every column that is allowed to be saved.
    protected $fillable = [
        'name',
        'email',
        'course',
        'year_level'
    ];
}