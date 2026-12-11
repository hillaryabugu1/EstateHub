<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyImage extends Model
{
    protected $fillable = [
        'property_id',
        'image_path',
        'is_thumbnail',
    ];

    // Each image belongs to one property
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}