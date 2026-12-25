<?php

namespace App\Http\Controllers;

use App\Models\Buyer\Assignment;
use App\Models\Buyer\Member;
use App\Models\GlobalSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MemberLookupController extends Controller
{
    public function index(): Response
    {
        return $this->page();
    }

    public function lookup(Request $request): Response
    {
        if (! is_string($request->input('member_id')) || ! is_string($request->input('email') ?? '') || strlen($request->input('email') ?? '') > 254) {
            return $this->page(['error' => 'Please check the member ID and email format.']);
        }

        $code = strtoupper(trim((string) $request->string('member_id')));
        $email = strtolower(trim((string) $request->string('email')));
        $short = preg_match('/^(?:SW-)?(?:…|\.{3})?([0-9A-HJKMNP-TV-Z]{8})$/Du', $code, $parts);
        if (! $short && ! preg_match('/^SW-[0-9A-HJKMNP-TV-Z]{26}$/D', $code)) {
            return $this->page(['error' => 'Enter your full SW- ID or the last eight letters and numbers.']);
        }

        $query = Member::query()->select(['id', 'tier_id', 'status', 'joined_on', 'member_code']);
        if ($short) {
            $query->whereLike('member_code', '%'.$parts[1]);
        } else {
            $query->where('member_code', $code);
        }

        $matches = $query->limit(2)->get();
        if ($matches->count() > 1) {
            return $this->page(['error' => 'Please use your full member ID to find the correct membership.']);
        }

        $member = $matches->first();
        $detailed = $email !== '';
        if (! $member || ($detailed && ! Member::whereKey($member->id)->where('email', $email)->exists())) {
            return $this->page(['error' => 'No match found. Check your member ID and any email you entered.']);
        }

        $fields = ['status', 'quantity', 'created_at', 'shipped_at', 'delivered_at', 'cancelled_at'];
        if ($detailed) {
            $fields = [...$fields, 'product_name', 'retail_cents'];
        }
        $orders = $member->assignments()->latest('id')->get($fields);
        $delivered = $orders->where('status', 'Delivered');

        return $this->page([
            'shortId' => 'SW-…'.substr($member->member_code, -8),
            'tier' => $member->tier->name,
            'status' => $member->status,
            'tierChanges' => $member->history()->where('entity', 'Member')->where('event', 'Tier changed')
                ->get(['changes', 'created_at'])->map(fn ($activity) => [
                    'date' => $activity->created_at->toFormattedDateString(),
                    'from' => $activity->changes['tier']['from'],
                    'to' => $activity->changes['tier']['to'],
                ]),
            'joined' => $member->joined_on->format('F Y'),
            'orders' => $orders,
            'received' => $delivered->sum('quantity'),
            'pending' => $orders->whereIn('status', Assignment::PENDING_STATUSES)->sum('quantity'),
            'detailed' => $detailed,
            'retail' => $detailed ? $delivered->sum(fn ($row) => $row->quantity * $row->retail_cents) : null,
        ]);
    }

    private function page(array $data = []): Response
    {
        return response()->view('buyer.member', ['settings' => GlobalSetting::current(), ...$data], isset($data['error']) ? 422 : 200)
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
