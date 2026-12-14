<?php

namespace Tests\Feature;

use App\Models\Chef;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiChefTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_chef_response_includes_optional_profile_fields(): void
    {
        $chef = Chef::create([
            'name' => 'Chef Jawa',
            'bio' => 'Memasak hidangan Jawa.',
            'description' => 'Berpengalaman mengolah masakan tradisional.',
            'featured_dishes' => "Rawon\nGudeg",
            'expertise' => 'Masakan tradisional',
            'experience_years' => 12,
            'specialization' => 'Rawon',
        ]);

        $this->getJson('/api/chefs')
            ->assertOk()
            ->assertJsonPath('data.0.id', $chef->id)
            ->assertJsonPath('data.0.description', 'Berpengalaman mengolah masakan tradisional.')
            ->assertJsonPath('data.0.featured_dishes', "Rawon\nGudeg");
    }
}
