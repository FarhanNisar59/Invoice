<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class education extends Model
{
    use HasFactory;
    protected $table ='education';
    protected $fillable = [
    'Degree',
    'Institute',
    'G_year',
    'Duration',
    'uid',
    'created_at',
    'updated_at',
    ];
    public function education()
    {
        return $this->hasOne(education::class, 'uid', 'id');
    }
}
