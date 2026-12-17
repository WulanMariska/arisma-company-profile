<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageStatistic extends Model
{
    protected $fillable = [
        'value',
        'label',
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