<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Department extends Model
{
    protected $fillable = [
        'college_id',
        'name',
        'slug',
        'about',
        'photo',
        'hod_name',
        'hod_photo',
        'hod_about',
        'adm_requirements',
        'dept_curriculum',
        'staff_profiles',
    ];

    protected static function booted(): void
    {
        static::creating(function (Department $department) {
            if (empty($department->slug)) {
                $department->slug = Str::slug($department->name);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'adm_requirements' => 'array',
            'dept_curriculum' => 'array',
        ];
    }

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class);
    }
}
