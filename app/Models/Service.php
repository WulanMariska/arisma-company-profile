<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'image',
        'description',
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

    public function detailContent(): HasOne
    {
        return $this->hasOne(ServiceDetailContent::class);
    }

    public function detailItems(): HasMany
    {
        return $this->hasMany(ServiceDetailItem::class);
    }
}
