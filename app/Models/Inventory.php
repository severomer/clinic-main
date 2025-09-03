<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventories';

    protected $fillable = [
        'vet_id',
        'name',
        'type',
        'description',
        'quantity',
        'minimum_quantity',
        'unit',
        'expiry_date',
        'notes',
        'manufacturer',
        'batch_number',
        'storage_location',
        'usage_instructions',
        'side_effects'
    ];

    protected $casts = [
        'expiry_date' => 'date'
    ];

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function vet(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->minimum_quantity;
    }
} 