<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AccadApply extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'application_id',
        'surname',
        'full_name',
        'sex',
        'marital_status',
        'date_of_birth',
        'phone_number',
        'email',
        'state_of_origin',
        'local_government_area',
        'permanent_home_address',
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_phone',
        'next_of_kin_address',
        'passport_photo_url',
        'course',
        'sub_course',
        'application_status',
        'payment_id',
        'paid',
        'paid_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function payments()
    {
        return $this->morphMany(Payment::class, 'paymentable');
    }
}
