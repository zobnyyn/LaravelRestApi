<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Organization;
use App\Models\Building;
use App\Models\Activity;
use App\Models\Phone;

class OrganizationsApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Настройка перед каждым тестом
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Устанавливаем значение константы PHPUNIT_RUNNING для определения в тестах
        if (!defined('PHPUNIT_RUNNING')) {
            define('PHPUNIT_RUNNING', true);
        }

        // Отключаем обработку исключений для получения более информативных ошибок в тестах
        $this->withHeaders(['X-Skip-Exception-Handling' => 'true']);
    }

    public function test_index_returns_organizations()
    {
        $this->withoutMiddleware(['api.key']);

        $orgs = Organization::factory()->count(2)->create();

        // добавим телефоны и активности
        foreach ($orgs as $org) {
            Phone::factory()->for($org)->create();
            $act = Activity::factory()->create();
            $org->activities()->attach($act->id);
        }

        $response = $this->getJson('/api/organizations');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    [
                        'id',
                        'name',
                        'building_id',
                        'building',
                        'phones',
                        'activities',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);

        $this->assertCount(2, $response->json('data'));
    }

    public function test_index_with_pagination_returns_meta()
    {
        $this->withoutMiddleware(['api.key']);

        Organization::factory()->count(3)->create();

        $response = $this->getJson('/api/organizations?per_page=1');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'meta' => [
                    'total', 'per_page', 'current_page', 'last_page'
                ],
            ]);

        $this->assertCount(1, $response->json('data'));
    }

    public function test_show_returns_organization()
    {
        $this->withoutMiddleware(['api.key']);

        $org = Organization::factory()->create(['name' => 'Org Show Test']);
        Phone::factory()->for($org)->create();
        $act = Activity::factory()->create();
        $org->activities()->attach($act->id);

        $response = $this->getJson('/api/organizations/' . $org->id);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Org Show Test',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id','name','building_id','building','phones','activities','created_at','updated_at'
                ],
            ]);
    }

    public function test_show_returns_404_for_missing_organization()
    {
        $this->withoutMiddleware(['api.key']);

        $response = $this->getJson('/api/organizations/99999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Organization not found',
            ]);
    }

    public function test_search_by_name_requires_name_parameter()
    {
        $this->withoutMiddleware(['api.key']);

        $response = $this->getJson('/api/organizations/search/name');

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'message',
                'errors',
            ]);
    }

    public function test_search_by_name_returns_matches()
    {
        $this->withoutMiddleware(['api.key']);

        Organization::factory()->create(['name' => 'Alpha Company']);
        Organization::factory()->create(['name' => 'Beta Company']);

        $response = $this->getJson('/api/organizations/search/name?name=Alpha');

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Alpha Company']);

        $this->assertCount(1, $response->json('data'));
    }

    public function test_search_by_building_returns_organizations_in_building()
    {
        $this->withoutMiddleware(['api.key']);

        $building = Building::factory()->create();

        $orgIn = Organization::factory()->create(['building_id' => $building->id]);
        $orgOut = Organization::factory()->create();

        $response = $this->getJson('/api/organizations/search/building/' . $building->id);

        $response->assertStatus(200);

        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals($orgIn->id, $data[0]['id']);
    }

    public function test_search_by_activity_returns_404_when_activity_missing()
    {
        $this->withoutMiddleware(['api.key']);

        $response = $this->getJson('/api/organizations/search/activity/99999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Activity not found',
            ]);
    }

    public function test_search_by_activity_includes_descendants()
    {
        $this->withoutMiddleware(['api.key']);

        $parent = Activity::factory()->create(['level' => 1]);
        $child = Activity::factory()->create(['parent_id' => $parent->id, 'level' => 2]);

        $org = Organization::factory()->create();
        $org->activities()->attach($child->id);

        // search by parent should return organization attached to child
        $response = $this->getJson('/api/organizations/search/activity/' . $parent->id);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals($org->id, $response->json('data')[0]['id']);
    }

    public function test_search_by_location_requires_lat_lng()
    {
        $this->withoutMiddleware(['api.key']);

        $response = $this->getJson('/api/organizations/search/radius');

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success', 'message', 'errors'
            ]);
    }

    public function test_search_by_location_returns_no_results_when_none()
    {
        $this->withoutMiddleware(['api.key']);

        // create building far away
        Building::factory()->create(['latitude' => 50.0, 'longitude' => 50.0]);

        $response = $this->getJson('/api/organizations/search/radius?latitude=0&longitude=0&radius=1');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [],
            ]);
    }

    public function test_search_by_location_returns_organizations_within_radius()
    {
        $this->withoutMiddleware(['api.key']);

        $building = Building::factory()->create(['latitude' => 10.0, 'longitude' => 10.0]);
        $org = Organization::factory()->create(['building_id' => $building->id]);

        $response = $this->getJson('/api/organizations/search/radius?latitude=10&longitude=10&radius=1');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals($org->id, $response->json('data')[0]['id']);
    }

    public function test_search_by_rectangle_requires_params()
    {
        $this->withoutMiddleware(['api.key']);

        $response = $this->getJson('/api/organizations/search/rectangle');

        $response->assertStatus(422)
            ->assertJsonStructure(['success','message','errors']);
    }

    public function test_search_by_rectangle_returns_no_results_when_none()
    {
        $this->withoutMiddleware(['api.key']);

        Building::factory()->create(['latitude' => 50.0, 'longitude' => 50.0]);

        $response = $this->getJson('/api/organizations/search/rectangle?latMin=0&latMax=1&lngMin=0&lngMax=1');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [],
            ]);
    }

    public function test_search_by_rectangle_returns_organizations_inside()
    {
        $this->withoutMiddleware(['api.key']);

        $building = Building::factory()->create(['latitude' => 5.0, 'longitude' => 5.0]);
        $org = Organization::factory()->create(['building_id' => $building->id]);

        $response = $this->getJson('/api/organizations/search/rectangle?latMin=4&latMax=6&lngMin=4&lngMax=6');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals($org->id, $response->json('data')[0]['id']);
    }
}
