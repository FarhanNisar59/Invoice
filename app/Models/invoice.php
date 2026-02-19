<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class invoice extends Model
{
    use HasFactory;
    protected $table = 'invoice1';

    protected $fillable = [
        'description',
        'client',
        'date',
        'invoice',
        'order_no',
        'image',
        'uid',
        'items',
    ];
    protected $casts = [
        'items' => 'array',
    ];

    
}
