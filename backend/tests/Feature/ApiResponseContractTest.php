<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Exercise\Models\Exercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiResponseContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_status_data_contract_with_json_api_user(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.user.type', 'users')
            ->assertJsonPath('data.user.attributes.email', 'ada@example.test')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'user' => ['id', 'type', 'attributes'],
                    'token',
                ],
            ]);
    }

    public function test_exercise_index_returns_status_data_contract_with_json_api_resources(): void
    {
        $user = User::factory()->create();

        Exercise::create([
            'slug' => 'select-employees',
            'title' => 'Select employees',
            'description' => 'Return employee names.',
            'level' => 'basic',
            'schema_sql' => 'CREATE TABLE employees (id INTEGER PRIMARY KEY, name TEXT NOT NULL);',
            'order' => 1,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/exercises');

        $response
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.type', 'exercises')
            ->assertJsonPath('data.0.attributes.title', 'Select employees')
            ->assertJsonStructure([
                'status',
                'data' => [
                    [
                        'id',
                        'type',
                        'attributes' => [
                            'slug',
                            'title',
                            'description',
                            'level',
                            'schema_sql',
                            'order',
                            'is_owner',
                            'created_at',
                        ],
                    ],
                ],
            ]);
    }
}
