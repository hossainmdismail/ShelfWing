<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends PortalRecord
{
    protected $table = 'buyer_assignments';

    public const PENDING_STATUSES = ['Assigned', 'Shipped'];

    public const NEXT = ['Assigned' => ['Shipped', 'Delivered', 'Cancelled'], 'Shipped' => ['Delivered', 'Cancelled'], 'Delivered' => [], 'Cancelled' => []];

    protected $attributes = ['status' => 'Assigned'];

    protected $fillable = ['member_id', 'tier_id', 'product_id', 'product_name', 'sku', 'quantity', 'retail_cents', 'cost_cents'];

    protected function casts(): array
    {
        return ['delivered_at' => 'datetime', 'shipped_at' => 'datetime', 'cancelled_at' => 'datetime'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(Tier::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('status', 'Delivered');
    }
}
