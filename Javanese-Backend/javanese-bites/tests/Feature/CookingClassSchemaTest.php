<?php

namespace Tests\Feature;

use App\Models\Chef;
use App\Models\ClassEnrollment;
use App\Models\ClassPayment;
use App\Models\ClassSchedule;
use App\Models\CookingClass;
use App\Models\Kuliner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CookingClassSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_cooking_classes_relate_existing_food_users_and_manual_payments(): void
    {
        $chef = Chef::create([
            'name' => 'Chef Jawa',
            'bio' => 'Memasak hidangan Jawa.',
            'expertise' => 'Masakan tradisional',
            'experience_years' => 12,
            'specialization' => 'Rawon',
        ]);
        $kuliner = Kuliner::create(['nama_kuliner' => 'Rawon']);
        $class = CookingClass::create([
            'chef_id' => $chef->id,
            'id_kuliner' => $kuliner->id_kuliner,
            'title' => 'Kelas Rawon',
            'price_per_meeting' => 150000,
        ]);
        $schedule = ClassSchedule::create([
            'cooking_class_id' => $class->id,
            'starts_at' => now()->addWeek(),
            'capacity' => 12,
        ]);
        $user = User::factory()->create();
        $enrollment = ClassEnrollment::create([
            'user_id' => $user->id,
            'class_schedule_id' => $schedule->id,
        ]);
        $payment = ClassPayment::create([
            'class_enrollment_id' => $enrollment->id,
            'amount' => 150000,
            'payment_due_at' => now()->addDay(),
        ]);

        $this->assertSame('Rawon', $class->fresh()->kuliner->nama_kuliner);
        $this->assertTrue($class->fresh()->chef->is($chef));
        $this->assertTrue($schedule->fresh()->cookingClass->is($class));
        $this->assertTrue($enrollment->fresh()->user->is($user));
        $this->assertTrue($payment->fresh()->enrollment->is($enrollment));
        $this->assertSame('150000.00', $payment->fresh()->amount);
        $this->assertSame(ClassPayment::STATUS_PENDING_PAYMENT, $payment->fresh()->status);
    }
}
