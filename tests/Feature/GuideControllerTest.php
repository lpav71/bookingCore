<?php

namespace Tests\Feature;

use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_active_guides()
    {
        Guide::factory()->create(['is_active' => true]);
        Guide::factory()->create(['is_active' => false]);

        $response = $this->get('/api/guides');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_can_filter_guides_by_min_experience()
    {
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);

        $response = $this->get('/api/guides?min_experience=3');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.experience_years', 5);
    }
}