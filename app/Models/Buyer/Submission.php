<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends PortalRecord
{
    protected $table = 'buyer_submissions';

    protected $fillable = ['assignment_id', 'type', 'body'];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
