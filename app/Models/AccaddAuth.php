<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AccaddAuth extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'email',
        'full_name',
        'is_email_verified',
        'user_id',
    ];

    protected $casts = [
        'is_email_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
