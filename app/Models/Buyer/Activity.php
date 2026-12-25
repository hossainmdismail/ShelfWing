<?php

namespace App\Models\Buyer;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Activity extends Model
{
    public $timestamps = false;

    protected $table = 'buyer_activities';

    protected $guarded = ['id'];

    protected $hidden = ['profile_changes'];

    protected function casts(): array
    {
        return ['changes' => 'array', 'profile_changes' => 'encrypted:array', 'created_at' => 'datetime'];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function summary(): string
    {
        return collect($this->getAttribute('changes'))->map(function ($value, $key) {
            $label = Str::headline($key);

            return is_array($value) ? $label.' '.($value['from'] ?? '—').' → '.($value['to'] ?? '—') : $label;
        })->implode(' · ');
    }
}
