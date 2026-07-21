<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    public const STATUSES = [
        'available' => 'Disponible',
        'maintenance' => 'En mantenimiento',
        'sold' => 'Vendido',
    ];

    protected $fillable = [
        'category_id', 'brand', 'model', 'year',
        'license_plate', 'color', 'price', 'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
