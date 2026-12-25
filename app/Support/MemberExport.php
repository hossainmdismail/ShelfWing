<?php

namespace App\Support;

use App\Models\Buyer\Activity;
use App\Models\Buyer\Member;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberExport
{
    private static function safe(mixed $value): string
    {
        $text = (string) $value;

        return preg_match('/^[\s\x{FEFF}]*[=+@-]/u', $text) ? "'".$text : $text;
    }

    public static function download(Builder $query): StreamedResponse
    {
        abort_unless(auth()->user()?->can('viewAny', Member::class), 403);
        Activity::create(['actor_id' => auth()->id(), 'entity' => 'Member', 'record_id' => 0, 'event' => 'CSV export', 'changes' => [], 'created_at' => now()]);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Member ID', 'Name', 'Email', 'Phone', 'WhatsApp', 'Location', 'Joined', 'Tier', 'Status', 'Received units', 'Received retail USD'], escape: '');
            foreach ($query->with('tier')->lazy(250) as $member) {
                fputcsv($out, array_map(self::safe(...), [
                    $member->member_code, $member->name, $member->email, $member->phone, $member->whatsapp,
                    $member->location, $member->joined_on->toDateString(), $member->tier->name, $member->status,
                    $member->units_received, number_format($member->received_cents / 100, 2, '.', ''),
                ]), escape: '');
            }
            fclose($out);
        }, 'buyer-members-'.today()->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }
}
