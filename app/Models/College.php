<?php

namespace App\Models;

use App\Observers\CollegeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[ObservedBy(CollegeObserver::class)]
class College extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'about',
        'photo',
        'dean_name',
        'dean_photo',
        'dean_about',
    ];

    protected static function booted(): void
    {
        static::creating(function (College $college) {
            if (empty($college->slug)) {
                $college->slug = Str::slug($college->name);
            }
        });
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }
}
