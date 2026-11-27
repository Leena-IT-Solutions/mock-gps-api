<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MockLog extends Model
{
    protected $fillable = [
        'user_id',
        'device_id',
        'device_model',
        'action',
        'mode',
        'latitude',
        'longitude',
        'route_origin',
        'route_destination',
        'city_name',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
