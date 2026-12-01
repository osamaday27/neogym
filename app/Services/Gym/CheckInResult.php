<?php

namespace App\Services\Gym;

use App\Models\Gym\Attendance;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;

final class CheckInResult
{
    public const OK = 'ok';
    public const NOT_FOUND = 'not_found';
    public const MEMBER_BLOCKED = 'member_blocked';
    public const NO_SUBSCRIPTION = 'no_subscription';
    public const FROZEN = 'frozen';
    public const ALREADY_CHECKED_IN = 'already_checked_in';

    private function __construct(
        public readonly string $status,
        public readonly ?Member $member = null,
        public readonly ?MemberSubscription $subscription = null,
        public readonly ?Attendance $attendance = null,
    ) {
    }

    public static function ok(Member $m, MemberSubscription $s, Attendance $a): self
    {
        return new self(self::OK, $m, $s, $a);
    }

    public static function fail(string $status, ?Member $m = null, ?MemberSubscription $s = null, ?Attendance $a = null): self
    {
        return new self($status, $m, $s, $a);
    }

    public function successful(): bool
    {
        return $this->status === self::OK;
    }
}
