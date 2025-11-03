<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    // ✅ allow these fields to be mass assigned
    protected $fillable = [
        'title',
        'type',
        'description',
    ];
}
