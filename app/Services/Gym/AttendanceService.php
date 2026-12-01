<?php

namespace App\Services\Gym;

use App\Models\Gym\Attendance;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Check-in validation. Returns a CheckInResult describing the outcome so the UI
 * layer only decides how to present it.
 */
class AttendanceService
{
    public function checkIn(string $code, string $source = 'barcode'): CheckInResult
    {
        $code = strtoupper(trim($code));
        $member = Member::where('code', $code)->orWhere('card_number', $code)->first();

        if (! $member) {
            return CheckInResult::fail(CheckInResult::NOT_FOUND);
        }

        if (in_array($member->status, ['suspended', 'inactive'], true)) {
            return CheckInResult::fail(CheckInResult::MEMBER_BLOCKED, $member);
        }

        $subscription = $this->currentSubscription($member->id);

        if (! $subscription) {
            $frozen = MemberSubscription::where('member_id', $member->id)
                ->where('status', SubscriptionService::FROZEN)
                ->exists();

            return CheckInResult::fail($frozen ? CheckInResult::FROZEN : CheckInResult::NO_SUBSCRIPTION, $member);
        }

        // Lock the member row so two scanners cannot double-record the same visit.
        return DB::transaction(function () use ($member, $subscription, $source) {
            Member::whereKey($member->id)->lockForUpdate()->first();

            $existing = Attendance::where('member_id', $member->id)
                ->whereBetween('checkin_at', [today()->startOfDay(), today()->endOfDay()])
                ->first();

            if ($existing) {
                return CheckInResult::fail(CheckInResult::ALREADY_CHECKED_IN, $member, $subscription, $existing);
            }

            $attendance = Attendance::create([
                'member_id' => $member->id,
                'checkin_at' => Carbon::now(),
                'source' => $source,
            ]);

            return CheckInResult::ok($member, $subscription, $attendance);
        });
    }

    public function currentSubscription(int $memberId): ?MemberSubscription
    {
        return MemberSubscription::with(['plan:id,name', 'trainer:id,first_name,last_name'])
            ->where('member_id', $memberId)
            ->where('status', 'active')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->latest('end_date')
            ->first();
    }
}
