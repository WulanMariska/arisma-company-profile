<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterCategory extends Model
{
    protected $fillable = [
        'type',
        'label',
        'url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}