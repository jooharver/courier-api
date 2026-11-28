<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_paginated_couriers_sorted_by_name_default()
    {
        Courier::factory()->create(['name' => 'Zack']);
        Courier::factory()->create(['name' => 'Albert']);

        $response = $this->getJson('/api/couriers');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.name', 'Albert')
                 ->assertJsonPath('data.1.name', 'Zack');
    }

    public function test_can_sort_couriers_by_created_at()
    {
        $first = Courier::factory()->create(['name' => 'A', 'created_at' => now()->subDay()]);
        $second = Courier::factory()->create(['name' => 'B', 'created_at' => now()]);

        $response = $this->getJson('/api/couriers?sort=created_at');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.name', 'B') // newest first
                 ->assertJsonPath('data.1.name', 'A');
    }

    public function test_can_search_courier_by_partial_and_split_name()
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Setiawan']);

        $response = $this->getJson('/api/couriers?search=budi agung');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_can_filter_couriers_by_multiple_levels()
    {
        Courier::factory()->create(['level' => 1]);
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertStatus(200)
                 ->assertJsonCount(2, 'data');
    }

    public function test_can_create_courier_with_valid_data()
    {
        $payload = [
            'name' => 'John Doe',
            'phone_number' => '08123456789',
            'level' => 3
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'John Doe']);
                 
        $this->assertDatabaseHas('couriers', ['name' => 'John Doe']);
    }

    public function test_cannot_create_courier_with_invalid_level()
    {
        $payload = [
            'name' => 'John Doe',
            'level' => 6 // Invalid level
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['level']);
    }

    public function test_can_show_courier()
    {
        $courier = Courier::factory()->create();

        $response = $this->getJson('/api/couriers/' . $courier->id);

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => $courier->name]);
    }

    public function test_can_update_courier()
    {
        $courier = Courier::factory()->create(['level' => 2]);

        $response = $this->putJson('/api/couriers/' . $courier->id, [
            'level' => 4
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['level' => 4]);

        $this->assertDatabaseHas('couriers', ['id' => $courier->id, 'level' => 4]);
    }

    public function test_can_delete_courier()
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson('/api/couriers/' . $courier->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}