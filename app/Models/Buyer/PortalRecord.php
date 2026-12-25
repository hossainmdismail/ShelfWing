<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

abstract class PortalRecord extends Model
{
    protected static function booted(): void
    {
        static::created(fn (self $record) => $record->logEvent('Created'));
        static::updated(fn (self $record) => $record->logEvent('Updated'));
    }

    public function logEvent(string $event): void
    {
        $changes = [];
        $profile = [];
        $fields = $event === 'Created' ? $this->getAttributes() : $this->getChanges();
        foreach (Arr::except($fields, ['created_at', 'updated_at', 'id']) as $field => $value) {
            if ($field === 'tier_id' && $this instanceof Member) {
                $event = $this->wasRecentlyCreated && ! $this->getRawOriginal($field) ? 'Joined' : 'Tier changed';
                $changes['tier'] = ['from' => Tier::find($this->getRawOriginal($field))?->name, 'to' => Tier::findOrFail($value)->name];
            } elseif (in_array($field, ['status', 'available', 'quantity', 'retail_cents', 'cost_cents', 'tier_id', 'source', 'applied_at', 'joined_on', 'is_active', 'archived_at', 'sku', 'asin', 'type', 'member_code', 'tracking', 'delivered_at', 'shipped_at', 'cancelled_at'], true)) {
                $changes[$field] = ['from' => $this->getRawOriginal($field), 'to' => $value];
                if ($field === 'status' && $this->getRawOriginal($field) !== null) {
                    $event = $this->getRawOriginal($field).' → '.$value;
                }
            } else {
                $changes[$field] = 'Recorded';
                if (($this instanceof Lead || $this instanceof Member) && in_array($field, [...Lead::CONTACT, ...Member::PREFERENCES, 'application'], true) && $event !== 'Created' && $this->getRawOriginal('id')) {
                    $profile[$field] = ['from' => $this->getRawOriginal($field), 'to' => $value];
                }
            }
        }
        $subject = $this instanceof Submission ? $this->assignment : $this;
        Activity::create([
            'actor_id' => auth()->id(),
            'member_id' => $subject instanceof Member ? $subject->id : ($subject->member_id ?? null),
            'lead_id' => $subject instanceof Lead ? $subject->id : ($subject->lead_id ?? null),
            'product_id' => $subject instanceof Product ? $subject->id : ($subject->product_id ?? null),
            'entity' => class_basename($this), 'record_id' => $this->id,
            'event' => $event, 'changes' => $changes, 'profile_changes' => $profile ?: null, 'created_at' => now(),
        ]);
    }
}
