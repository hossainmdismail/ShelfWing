<?php

namespace App\Support;

use App\Models\Buyer\Assignment;
use App\Models\Buyer\Lead;
use App\Models\Buyer\Member;
use App\Models\Buyer\Product;
use App\Models\Buyer\Tier;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BuyerWorkflow
{
    private static function check(bool $condition, string $field, string $message): void
    {
        if (! $condition) {
            throw ValidationException::withMessages([$field => $message]);
        }
    }

    public static function registerMember(array $data): Member
    {
        return DB::transaction(function () use ($data) {
            $lead = Lead::create([
                ...Arr::only($data, Lead::CONTACT),
                'source' => 'Manual registration',
                'applied_at' => now(),
                'status' => 'Approved',
            ]);
            $member = self::convert($lead, $data['tier_id'], $data['joined_on']);
            $member->update(Arr::only($data, [...Member::PREFERENCES, 'profile_photo', 'profile_url', 'status']));

            return $member;
        });
    }

    public static function convert(Lead $lead, int $tierId, string $joinedOn): Member
    {
        return DB::transaction(function () use ($lead, $tierId, $joinedOn) {
            $lead = Lead::lockForUpdate()->findOrFail($lead->id);
            self::check($lead->status === 'Approved' && ! $lead->member()->exists(), 'tier_id', 'Only approved, unconverted leads can join.');
            self::check(! Member::where('email', $lead->email)->exists(), 'tier_id', 'A member already uses this email.');

            return Member::create([
                ...$lead->only(Lead::CONTACT),
                'member_code' => 'SW-'.Str::ulid(),
                'lead_id' => $lead->id,
                'tier_id' => Tier::findOrFail($tierId)->id,
                'joined_on' => $joinedOn,
            ]);
        }, 3);
    }

    public static function assign(int $memberId, int $productId, int $quantity): Assignment
    {
        return DB::transaction(function () use ($memberId, $productId, $quantity) {
            $member = Member::lockForUpdate()->findOrFail($memberId);
            $product = Product::lockForUpdate()->findOrFail($productId);
            self::check($member->status === 'Active', 'member_id', 'Choose an active member.');
            self::check($product->status === 'Active' && $quantity > 0 && $quantity <= $product->available, 'quantity', 'Check product status and available quantity.');
            $product->available -= $quantity;
            $product->save();

            return $member->assignments()->create([
                'product_id' => $product->id, 'product_name' => $product->name, 'sku' => $product->sku,
                'retail_cents' => $product->retail_cents, 'cost_cents' => $product->cost_cents,
                'tier_id' => $member->tier_id, 'quantity' => $quantity,
            ]);
        }, 3);
    }

    public static function transition(Assignment $assignment, string $status, ?string $tracking = null): Assignment
    {
        return DB::transaction(function () use ($assignment, $status, $tracking) {
            $row = Assignment::lockForUpdate()->findOrFail($assignment->id);
            self::check(in_array($status, Assignment::NEXT[$row->status], true), 'status', 'This delivery can no longer move to that status.');
            if ($status === 'Cancelled') {
                $product = Product::lockForUpdate()->findOrFail($row->product_id);
                $product->available += $row->quantity;
                $product->save();
            }
            if ($status === 'Shipped') {
                $row->tracking = $tracking;
            }
            $row->{strtolower($status).'_at'} = now();
            $row->status = $status;
            $row->save();

            return $row;
        }, 3);
    }

    public static function adjustStock(Product $product, int $delta): void
    {
        DB::transaction(function () use ($product, $delta) {
            $row = Product::lockForUpdate()->findOrFail($product->id);
            self::check($delta !== 0 && $row->available + $delta >= 0, 'delta', 'Stock cannot go below zero. Enter a nonzero change.');
            $row->available += $delta;
            $row->save();
        }, 3);
    }
}
