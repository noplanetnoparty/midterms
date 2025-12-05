<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'fec_candidate_id',
        'vote_smart_id',
        'wikidata_qid',
        'name',
        'party',
        'incumbent',
        'email',
        'phone',
        'website',
        'twitter',
        'facebook',
        'photo_url',
        'bio',
        'raw_data',
    ];

    protected $casts = [
        'incumbent' => 'boolean',
        'raw_data' => 'array',
    ];

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
