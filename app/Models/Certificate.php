<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;
    protected $table ='certificates';
    protected $fillable = [
    'Name',
    'organization',
    'issue_date',
    'uid',
    'created_at',
    'updated_at',
    ];
    
}
