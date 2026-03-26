<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gym\MembershipPlan;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => ['ar'=>'شهري', 'en'=>'Monthly'],
                'duration_days' => 30,
                'price' => 600,
                'description' => ['ar'=>'اشتراك شهر واحد', 'en'=>'One month membership'],
                'status' => 'active',
            ],
            [
                'name' => ['ar'=>'3 شهور', 'en'=>'Quarterly'],
                'duration_days' => 90,
                'price' => 1600,
                'description' => ['ar'=>'اشتراك ثلاثة أشهر', 'en'=>'Three months membership'],
                'status' => 'active',
            ],
            [
                'name' => ['ar'=>'سنوي', 'en'=>'Yearly'],
                'duration_days' => 365,
                'price' => 5500,
                'description' => ['ar'=>'اشتراك سنوي', 'en'=>'Annual membership'],
                'status' => 'active',
            ],
        ];

        foreach($plans as $p){
            MembershipPlan::firstOrCreate(
                ['duration_days'=>$p['duration_days'], 'price'=>$p['price']],
                $p
            );
        }
    }
}