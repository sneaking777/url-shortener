<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature-тесты контроллера ссылок.
 *
 * @package Tests\Feature
 * @extends TestCase
 */
class LinkControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест создания ссылки.
     *
     * @return void
     */
    public function test_create_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/links', [
                'original_url' => 'https://example.com',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['id', 'code', 'original_url']);

        $this->assertDatabaseHas('links', [
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
        ]);
    }

    /**
     * Тест: создание ссылки требует авторизации.
     *
     * @return void
     */
    public function test_create_link_requires_auth(): void
    {
        $response = $this->postJson('/api/links', [
            'original_url' => 'https://example.com',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Тест: валидация URL при создании ссылки.
     *
     * @return void
     */
    public function test_create_link_validates_url(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/links', [
                'original_url' => 'not-a-url',
            ]);

        $response->assertStatus(422);
    }

    /**
     * Тест: получение списка ссылок пользователя.
     *
     * @return void
     */
    public function test_index_returns_user_links(): void
    {
        $user = User::factory()->create();
        Link::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/links');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    /**
     * Тест: удаление ссылки.
     *
     * @return void
     */
    public function test_delete_link(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/links/{$link->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('links', ['id' => $link->id]);
    }

    /**
     * Тест: получение статистики кликов по ссылке.
     *
     * @return void
     */
    public function test_stats_returns_clicks(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/links/{$link->id}/stats");

        $response->assertStatus(200);
    }
}
