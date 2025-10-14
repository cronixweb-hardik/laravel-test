<?php

namespace Tests\Feature\Api\Todo;

use App\Enums\TodoStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class CreateTodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_todo_with_default_status(): void
    {
        $payload = [
            'title' => 'Buy groceries',
            'description' => 'Pick up milk and bread',
        ];

        $response = $this->postJson('/api/todos', $payload);

        $response->assertCreated()
            ->assertJson(static function (AssertableJson $json): void {
                $json->has('data', static function (AssertableJson $data): void {
                    $data->where('title', 'Buy groceries')
                        ->where('description', 'Pick up milk and bread')
                        ->where('status', TodoStatus::Pending->value)
                        ->etc();
                });
            });

        $this->assertDatabaseHas('todos', [
            'title' => 'Buy groceries',
            'description' => 'Pick up milk and bread',
            'status' => TodoStatus::Pending->value,
        ]);
    }

    public function test_it_allows_setting_custom_status(): void
    {
        $payload = [
            'title' => 'Submit report',
            'status' => TodoStatus::Processing->value,
        ];

        $response = $this->postJson('/api/todos', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.status', TodoStatus::Processing->value);

        $this->assertDatabaseHas('todos', [
            'title' => 'Submit report',
            'status' => TodoStatus::Processing->value,
        ]);
    }

    public function test_it_rejects_invalid_status_values(): void
    {
        $payload = [
            'title' => 'Walk the dog',
            'status' => 'in-progress',
        ];

        $response = $this->postJson('/api/todos', $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseMissing('todos', [
            'title' => 'Walk the dog',
        ]);
    }
}
