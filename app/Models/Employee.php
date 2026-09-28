<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'eno',
        'name',
        'designation',
        'department',
        'Email',
        'Dob',
        'gender',
        'salary',
        'joining_date',
        'status'
    ];
    protected $casts = [
        'Dob' => 'date',
        'joining_date' => 'date',
        'salary' => 'decimal:2',
    ];
}
