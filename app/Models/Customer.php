<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
       
        'account_number',
        'meter_number',
        'customer_type',
        'account_type',
        'first_name',
        'middle_name',
        'last_name',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'lga',
        'lng',
        'lat',
        'dt_id',
        'tariff_id',
    ];

    protected function casts(): array
    {
        return [
            'lng' => 'float',
            'lat' => 'float',
        ];
    }

    public function dt(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Dt::class, 'dt_id');
    }

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tariff::class, 'tariff_id');
    }
}

