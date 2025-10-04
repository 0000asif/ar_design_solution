<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'square_footage',
        'services',
        'amount',
        'transaction_id',
        'status'
    ];

    protected $casts = [
        'services' => 'array',
    ];
}
