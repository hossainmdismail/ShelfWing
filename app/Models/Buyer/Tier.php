<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tier extends PortalRecord
{
    protected $table = 'buyer_tiers';

    protected $fillable = ['description'];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function scopeWithDistribution(Builder $query): Builder
    {
        $delivered = Assignment::delivered()->whereColumn('tier_id', 'buyer_tiers.id');

        return $query->withCount('members')->addSelect([
            'units' => (clone $delivered)->selectRaw('COALESCE(SUM(quantity),0)'),
            'total_cents' => (clone $delivered)->selectRaw('COALESCE(SUM(quantity * retail_cents),0)'),
            'actual_cents' => (clone $delivered)->selectRaw('COALESCE(SUM(quantity * cost_cents),0)'),
        ]);
    }
}
