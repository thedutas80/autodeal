<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_code', 'brand', 'model', 'year', 'price', 'mileage',
        'color', 'transmission', 'fuel_type', 'engine_cc', 'plate_number',
        'condition', 'vin', 'description', 'photos', 'status',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'year' => 'integer',
            'price' => 'decimal:2',
            'engine_cc' => 'integer',
        ];
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
