<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'year',
        'description',
    ];

    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class);
    }
}
