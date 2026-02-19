<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class experience extends Model
{
    use HasFactory;
    protected $table ='experience';
    protected $fillable = [
    'Company',
    'Job_title',
    'start_date',
    'End_date',
    'uid',
    'created_at',
    'updated_at',
    ];
}
