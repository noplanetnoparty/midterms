<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $fillable = [
        'name',
        'code',
        'fips_code',
    ];

    public function counties(): HasMany
    {
        return $this->hasMany(County::class);
    }

    public function elections(): HasMany
    {
        return $this->hasMany(Election::class);
    }
}
