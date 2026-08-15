<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'features',
        'under_price',
        'over_price',
        'button_text',
        'pdf_file',
        'image',
        'status',
        'days',
        'type',
        'main_price_text',
        'main_price_desc',
        'sqft_number',
    ];
}
