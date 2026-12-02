<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym\PrivatePlanManagement;
use App\Models\Gym\PrivatePlan;
use App\Models\Gym\PrivatePlanSale;
use App\Models\Gym\Trainer;
use App\Support\GymPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PrivatePlanValidationTest extends TestCase
{
    use RefreshDatabase;

    private function trainer(string $status = 'active'): Trainer
    {
        return Trainer::create(['code' => 'TR-'.uniqid(), 'first_name' => 'Coach', 'last_name' => 'One', 'status' => $status]);
    }

    private function form(array $overrides = [])
    {
        $this->actingAs($this->staff([GymPermissions::TRAINERS]));
        $c = Livewire::test(PrivatePlanManagement::class)->call('setTab', 'form');
        foreach (array_merge([
            'name' => 'Strength 12', 'trainer_id' => $this->trainer()->id, 'duration_days' => 30,
            'total_sessions' => 12, 'session_duration' => 60, 'price_per_session' => 200, 'notify_before_end' => 3,
        ], $overrides) as $k => $v) {
            $c->set($k, $v);
        }

        return $c;
    }

    public function test_valid_plan_is_saved_with_server_computed_total(): void
    {
        $this->form()->set('total_price', 1)->call('save')->assertHasNoErrors();

        $plan = PrivatePlan::firstOrFail();
        $this->assertEquals(2400, $plan->total_price);
    }

    public function test_form_opens_with_sensible_defaults(): void
    {
        $this->actingAs($this->staff([GymPermissions::TRAINERS]));
        Livewire::test(PrivatePlanManagement::class)->call('setTab', 'form')
            ->assertSet('duration_days', 30)->assertSet('session_duration', 60)->assertSet('notify_before_end', 3)->assertSet('status', 'active');
    }

    public function test_required_fields(): void
    {
        $this->actingAs($this->staff([GymPermissions::TRAINERS]));
        Livewire::test(PrivatePlanManagement::class)->call('setTab', 'form')
            ->set('duration_days', '')->call('save')
            ->assertHasErrors(['name' => 'required', 'trainer_id' => 'required', 'duration_days' => 'required', 'total_sessions' => 'required', 'price_per_session' => 'required']);
        $this->assertSame(0, PrivatePlan::count());
    }

    public function test_numeric_bounds(): void
    {
        $this->form(['session_duration' => 5, 'price_per_session' => 0, 'duration_days' => 400, 'total_sessions' => 0])
            ->call('save')
            ->assertHasErrors(['session_duration' => 'min', 'price_per_session' => 'min', 'duration_days' => 'max', 'total_sessions' => 'min']);
    }

    public function test_sessions_cannot_exceed_days_and_notice_must_be_shorter_than_plan(): void
    {
        $this->form(['duration_days' => 7, 'total_sessions' => 10, 'notify_before_end' => 7])
            ->call('save')
            ->assertHasErrors(['total_sessions' => 'lte', 'notify_before_end' => 'lt']);
    }

    public function test_inactive_trainer_rejected_for_new_plan(): void
    {
        $this->form(['trainer_id' => $this->trainer('vacation')->id])->call('save')->assertHasErrors(['trainer_id' => 'exists']);
    }

    public function test_duplicate_name_for_same_trainer_rejected_but_allowed_on_self_edit(): void
    {
        $c = $this->form();
        $trainerId = $c->get('trainer_id');
        $c->call('save')->assertHasNoErrors();

        $this->form(['trainer_id' => $trainerId])->call('save')->assertHasErrors(['name' => 'unique']);

        $plan = PrivatePlan::first();
        Livewire::test(PrivatePlanManagement::class)->call('edit', $plan->id)->set('price_per_session', 250)->call('save')->assertHasNoErrors();
        $this->assertEquals(3000, $plan->fresh()->total_price);
    }

    public function test_editing_keeps_plan_of_now_inactive_trainer_valid(): void
    {
        $c = $this->form();
        $c->call('save')->assertHasNoErrors();
        $plan = PrivatePlan::first();
        Trainer::whereKey($plan->trainer_id)->update(['status' => 'vacation']);

        Livewire::test(PrivatePlanManagement::class)->call('edit', $plan->id)->set('total_sessions', 10)->call('save')->assertHasNoErrors();
    }

    public function test_live_validation_and_cleared_inputs_do_not_crash(): void
    {
        $this->form()->set('price_per_session', '')->assertHasErrors(['price_per_session' => 'required'])->assertSet('total_price', 0.0)
            ->set('total_sessions', 'abc')->assertHasErrors(['total_sessions']);
    }

    public function test_plan_with_active_sales_cannot_be_deleted(): void
    {
        $this->form()->call('save');
        $plan = PrivatePlan::first();
        PrivatePlanSale::create(['member_id' => $this->member()->id, 'plan_id' => $plan->id, 'trainer_id' => $plan->trainer_id, 'price' => 100, 'total' => 100, 'status' => 'active']);

        Livewire::test(PrivatePlanManagement::class)->call('delete', $plan->id);
        $this->assertNotNull($plan->fresh());
    }

    public function test_validation_messages_are_arabic_in_arabic_locale(): void
    {
        app()->setLocale('ar');
        $this->form(['name' => ''])->call('save')->assertSee('حقل اسم الخطة مطلوب.');
    }
}
