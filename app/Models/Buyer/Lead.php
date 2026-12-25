<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Validation\ValidationException;

class Lead extends PortalRecord
{
    protected $table = 'buyer_leads';

    public const STATUSES = ['New', 'Contacted', 'Approved', 'Rejected', 'Cancelled'];

    public const CONTACT = ['name', 'email', 'phone', 'whatsapp', 'location', 'address', 'notes'];

    protected $fillable = [...self::CONTACT, 'source', 'applied_at', 'application', 'status'];

    protected $attributes = ['status' => 'New'];

    protected function casts(): array
    {
        return ['applied_at' => 'datetime', 'archived_at' => 'datetime'];
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    protected static function booted(): void
    {
        parent::booted();
        static::saving(function (self $lead) {
            if ($lead->exists && $lead->member()->exists()) {
                throw ValidationException::withMessages(['status' => 'This lead has already joined. Edit the member profile instead.']);
            }
            $lead->email = strtolower(trim($lead->email));
            $lead->archived_at = $lead->status === 'Cancelled' ? ($lead->archived_at ?? now()) : null;
        });
    }
}
