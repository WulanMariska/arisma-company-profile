<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalSetting extends Model
{
    protected $fillable = [
        'company_name',
        'company_description',
        'logo',
        'cta_title',
        'cta_description',
        'cta_button',
        'cta_url',
        'cta_image',
        'phone',
        'whatsapp',
        'email',
        'address',
        'address_url',
    ];
}