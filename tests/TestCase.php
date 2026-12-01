<?php

namespace Tests;

use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\SubscriptionPlan;
use App\Support\GymPermissions;
use App\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Locale redirects are a URL concern, not under test here.
        $this->withoutMiddleware([LocaleSessionRedirect::class, LaravelLocalizationRedirectFilter::class, LaravelLocalizationViewPath::class]);
    }

    protected function staff(array $permissions = [], array $attributes = []): User
    {
        foreach (array_merge(array_keys(GymPermissions::DEFINITIONS), [GymPermissions::DASHBOARD, GymPermissions::SETTINGS]) as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $user = User::forceCreate(array_merge([
            'name' => 'Staff '.uniqid(),
            'email' => uniqid().'@irondesk.test',
            'password' => Hash::make('secret-pass'),
            'Status' => 'Enabled',
            'roles_name' => json_encode([]),
            'email_verified_at' => now(),
        ], $attributes));

        $user->givePermissionTo($permissions);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $user;
    }

    protected function owner(): User
    {
        $user = $this->staff();
        $user->assignRole(Role::findOrCreate(GymPermissions::SUPER_ROLE, 'web'));

        return $user;
    }

    protected function member(array $attributes = []): Member
    {
        return Member::create(array_merge(['first_name' => 'Test', 'last_name' => 'Member', 'phone' => '0100'.random_int(1000000, 9999999)], $attributes));
    }

    protected function plan(array $attributes = []): SubscriptionPlan
    {
        return SubscriptionPlan::create(array_merge(['name' => 'Monthly', 'duration_days' => 30, 'price' => 500, 'status' => 'active'], $attributes));
    }

    protected function activeSubscription(Member $member, array $attributes = []): MemberSubscription
    {
        return MemberSubscription::create(array_merge([
            'member_id' => $member->id,
            'plan_id' => $this->plan()->id,
            'start_date' => today()->subDays(5),
            'end_date' => today()->addDays(25),
            'total' => 500,
            'status' => 'active',
        ], $attributes));
    }
}
