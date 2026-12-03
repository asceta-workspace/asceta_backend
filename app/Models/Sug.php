<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sug extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'department',
        'level',
        'phone',
        'email',
        'image_url',
        'bio',
        'tenure',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
