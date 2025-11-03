<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'theoretical_car',
        'theoretical_motorcycle',
        'car_beginner',
        'car_intermediate',
        'car_advanced',
        'car_defensive',
        'car_per_hour',
        'motor_beginner',
        'motor_intermediate',
        'motor_advanced',
        'motor_defensive',
        'motor_per_hour',
    ];
}
