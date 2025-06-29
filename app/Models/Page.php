<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Page extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = ['title', 'slug', 'content', 'latitude', 'longitude', 'meta'];

    protected $casts = [
        'content' => 'array',
        'meta' => 'array',
    ];

    public $timestamps = true;

    protected function content(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => is_array($value) ? json_encode($value) : $value,
            get: fn ($value) => json_decode($value, true)
        );
    }
}