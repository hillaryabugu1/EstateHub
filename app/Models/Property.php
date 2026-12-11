<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'property_type',
        'listing_type',
        'price',
        'description',
        'location',
        'city',
        'state',
        'phone_number',
        'bedrooms',
        'bathrooms',
        'toilets',
        'land_size',
        'land_size_unit',
        'thumbnail',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    // A property belongs to one user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // A property can have multiple images
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }
}