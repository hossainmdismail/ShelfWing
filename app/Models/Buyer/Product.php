<?php

namespace App\Models\Buyer;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends PortalRecord
{
    protected $table = 'buyer_products';

    protected $fillable = ['name', 'brand', 'category', 'image', 'guide_path', 'guide_name', 'asin', 'sku', 'amazon_url', 'retail_cents', 'cost_cents', 'available', 'status'];

    protected $attributes = ['status' => 'Active'];

    public function hasPdfGuide(): bool
    {
        return (bool) preg_match('~^buyer-guides/[^/]+\.pdf$~iD', $this->guide_path ?? '');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }
}
