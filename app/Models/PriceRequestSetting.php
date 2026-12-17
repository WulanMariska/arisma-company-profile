<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceRequestSetting extends Model
{
    protected $fillable = [
        'label',
        'title',
        'description',
        'primary_button_text',
        'primary_button_link',
        'secondary_button_text',
        'secondary_button_link',
    ];
}
