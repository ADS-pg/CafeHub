<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_name',
        'rating',
        'comment',
        'is_published',
        'source',
        'source_id',
        'created_at',
        'updated_at',
    ];
}