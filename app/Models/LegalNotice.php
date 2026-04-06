<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalNotice extends Model
{
    use HasFactory;

    protected $fillable = [
        'publisher_name',
        'street_address',
        'postal_code',
        'city',
        'email',
        'phone',
        'supplementary_text',
    ];

    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }
}
