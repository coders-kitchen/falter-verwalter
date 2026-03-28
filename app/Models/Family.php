<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'description',
    ];

    protected $casts = [
        'type' => 'string',
    ];

    public function species(): HasMany
    {
        return $this->hasMany(Species::class);
    }

    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class, 'family_id');
    }

    public function subfamilies(): HasMany
    {
        return $this->hasMany(Subfamily::class);
    }

    /**
     * Scope for butterfly families
     */
    public function scopeButterflies($query)
    {
        return $query->where('type', 'butterfly');
    }

    /**
     * Scope for plant families
     */
    public function scopePlants($query)
    {
        return $query->where('type', 'plant');
    }
}
