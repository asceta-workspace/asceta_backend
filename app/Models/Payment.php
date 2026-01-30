<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use \Illuminate\Database\Eloquent\Concerns\HasUuids;

    protected $fillable = [
        'txn_ref',
        'merchant_code',
        'amount',
        'currency',
        'description',
        'payment_reference',
        'transaction_date',
        'response_code',
        'response_description',
        'status',
        'customer_email',
        'paymentable_type',
        'paymentable_id',
    ];

    public function paymentable()
    {
        return $this->morphTo();
    }
}
