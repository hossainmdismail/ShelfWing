<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends PortalRecord
{
    protected $table = 'buyer_payment_methods';

    protected $fillable = ['member_id', 'provider', 'bank_name', 'holder', 'reference', 'is_active'];

    protected $hidden = ['bank_name', 'holder', 'reference'];

    protected function casts(): array
    {
        return ['bank_name' => 'encrypted', 'holder' => 'encrypted', 'reference' => 'encrypted', 'is_active' => 'boolean'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
