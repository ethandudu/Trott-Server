<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Positions extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'device_id',
        'latitude',
        'longitude',
        'datetime',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
