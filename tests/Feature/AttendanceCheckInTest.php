<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym\QuickCheckIn;
use App\Models\Gym\Attendance;
use App\Services\Gym\AttendanceService;
use App\Services\Gym\CheckInResult;
use App\Services\Gym\SubscriptionService;
use App\Support\GymPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AttendanceCheckInTest extends TestCase
{
    use RefreshDatabase;

    private function checkIn(string $code): CheckInResult
    {
        return app(AttendanceService::class)->checkIn($code);
    }

    public function test_member_with_active_subscription_checks_in_once_per_day(): void
    {
        $member = $this->member();
        $this->activeSubscription($member);

        $this->assertSame(CheckInResult::OK, $this->checkIn($member->code)->status);
        $this->assertSame(CheckInResult::ALREADY_CHECKED_IN, $this->checkIn($member->code)->status);
        $this->assertSame(1, Attendance::count());
    }

    public function test_unknown_code_is_rejected(): void
    {
        $this->assertSame(CheckInResult::NOT_FOUND, $this->checkIn('NOPE-0000')->status);
    }

    public function test_member_without_subscription_is_rejected(): void
    {
        $member = $this->member();
        $this->activeSubscription($member, ['status' => 'expired', 'end_date' => today()->subDay()]);

        $this->assertSame(CheckInResult::NO_SUBSCRIPTION, $this->checkIn($member->code)->status);
        $this->assertSame(0, Attendance::count());
    }

    public function test_frozen_subscription_is_rejected(): void
    {
        $member = $this->member();
        $this->activeSubscription($member, ['status' => SubscriptionService::FROZEN]);

        $this->assertSame(CheckInResult::FROZEN, $this->checkIn($member->code)->status);
    }

    public function test_suspended_member_is_rejected(): void
    {
        $member = $this->member(['status' => 'suspended']);
        $this->activeSubscription($member);

        $this->assertSame(CheckInResult::MEMBER_BLOCKED, $this->checkIn($member->code)->status);
    }

    public function test_future_dated_subscription_does_not_grant_entry(): void
    {
        $member = $this->member();
        $this->activeSubscription($member, ['start_date' => today()->addDays(2), 'end_date' => today()->addDays(32)]);

        $this->assertSame(CheckInResult::NO_SUBSCRIPTION, $this->checkIn($member->code)->status);
    }

    public function test_quick_checkin_component_records_visit(): void
    {
        $this->actingAs($this->staff([GymPermissions::ATTENDANCE]));
        $member = $this->member();
        $this->activeSubscription($member);

        Livewire::test(QuickCheckIn::class)
            ->set('member_code', $member->code)
            ->call('searchMember')
            ->assertDispatchedBrowserEvent('show-toast', fn ($name, $data) => $data['type'] === 'success')
            ->assertSet('member.code', $member->code);

        $this->assertSame(1, Attendance::where('member_id', $member->id)->count());
    }
}
