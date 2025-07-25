<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'position_id',
        'name',
        'gender',
        'dob',
        'pob',
        'address',
        'phone',
        'nation_id_card',
    ];
}