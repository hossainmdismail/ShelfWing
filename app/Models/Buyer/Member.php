<?php

namespace App\Models\Buyer;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Member extends PortalRecord
{
    protected $table = 'buyer_members';

    public const STATUSES = ['Active', 'Paused', 'Inactive'];

    public const PREFERENCES = ['preferred_contact', 'contact_hours', 'postal_code', 'country', 'delivery_instructions', 'product_interests', 'product_exclusions'];

    protected $fillable = [...Lead::CONTACT, ...self::PREFERENCES, 'profile_photo', 'profile_url', 'joined_on', 'status', 'tier_id', 'lead_id', 'member_code'];

    protected $attributes = ['status' => 'Active'];

    protected function casts(): array
    {
        return ['joined_on' => 'date'];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(Tier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function submissions(): HasManyThrough
    {
        return $this->hasManyThrough(Submission::class, Assignment::class);
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function history(): Builder
    {
        return Activity::where(fn (Builder $q) => $q->where('member_id', $this->id)->orWhere('lead_id', $this->lead_id))->latest('id');
    }

    public function scopeWithDeliveryTotals(Builder $query): Builder
    {
        return $query->addSelect([
            'units_pending' => Assignment::whereIn('status', Assignment::PENDING_STATUSES)->whereColumn('member_id', 'buyer_members.id')->selectRaw('COALESCE(SUM(quantity),0)'),
            'units_received' => Assignment::delivered()->whereColumn('member_id', 'buyer_members.id')->selectRaw('COALESCE(SUM(quantity),0)'),
            'received_cents' => Assignment::delivered()->whereColumn('member_id', 'buyer_members.id')->selectRaw('COALESCE(SUM(quantity * retail_cents),0)'),
        ]);
    }
}
