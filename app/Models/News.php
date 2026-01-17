<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Added this use statement for HasUuids

class News extends Model
{
    use HasFactory, HasUuids; // Added HasFactory and HasUuids traits

    protected $fillable = [
        'title',
        'content',
        'image_url',
        'category',
        'status',
        'publish_date',
        'author_id',
    ];

    protected $casts = [
        'publish_date' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
