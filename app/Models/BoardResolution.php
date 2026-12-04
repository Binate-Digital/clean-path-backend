<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoardResolution extends Model
{
    protected $fillable = [
        'code',
        'title',
        'summary',
        'status',
        'opens_at',
        'closes_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function votes(): HasMany
    {
        return $this->hasMany(BoardResolutionVote::class);
    }

    public function tally(): array
    {
        $votes = $this->votes;
        $yes = $votes->where('vote', 'yes')->count();
        $no = $votes->where('vote', 'no')->count();
        $abstain = $votes->where('vote', 'abstain')->count();

        return [
            'yes' => $yes,
            'no' => $no,
            'abstain' => $abstain,
            'total' => $yes + $no + $abstain,
        ];
    }
}
