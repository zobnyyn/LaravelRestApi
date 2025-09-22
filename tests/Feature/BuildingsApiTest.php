<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Building;

class BuildingsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_buildings()
    {
        // Отключаем middleware по его алиасу
        $this->withoutMiddleware(['api.key']);

        Building::factory()->count(3)->create();

        $response = $this->getJson('/api/buildings');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    [
                        'id',
                        'address',
                        'latitude',
                        'longitude',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    public function test_index_returns_empty_array_when_no_buildings()
    {
        $this->withoutMiddleware(['api.key']);

        $response = $this->getJson('/api/buildings');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [],
            ]);

        $this->assertCount(0, $response->json('data'));
    }

    public function test_index_includes_created_building_data()
    {
        $this->withoutMiddleware(['api.key']);

        $building = Building::factory()->create(['address' => 'Тестовый адрес']);

        $response = $this->getJson('/api/buildings');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'address' => 'Тестовый адрес',
            ]);
    }
}
