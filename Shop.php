<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Live;

class Shop extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'phone',
        'facebook',
        'instagram',
        'lock_number',
        'zone',
        'latitude',
        'longitude',
        'image',
        'status',
    ];

    public function lives(): HasMany
    {
        return $this->hasMany(Live::class);
    }
}