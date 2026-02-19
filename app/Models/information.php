<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class information extends Model
{
    use HasFactory;
    protected $table ='users';
    protected $fillable = [
    'first',
    'last',
    'email',
    'age',
    'address',
    'dob',
    'phone',
    
    ];
}
