<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature-тесты веб-контроллера дашборда.
 *
 * @package Tests\Feature
 * @extends TestCase
 */
class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест: гость перенаправляется на логин.
     *
     * @return void
     */
    public function test_guest_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Тест: дашборд отображает ссылки пользователя.
     *
     * @return void
     */
    public function test_dashboard_shows_user_links(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee($link->code);
    }

    /**
     * Тест: дашборд не показывает чужие ссылки.
     *
     * @return void
     */
    public function test_dashboard_does_not_show_other_users_links(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee($link->code);
    }

    /**
     * Тест: пользователь может создать ссылку.
     *
     * @return void
     */
    public function test_user_can_create_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/dashboard/links', [
                'original_url' => 'https://example.com',
            ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('links', [
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
        ]);
    }

    /**
     * Тест: валидация URL при создании ссылки.
     *
     * @return void
     */
    public function test_create_link_validates_url(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/dashboard/links', [
                'original_url' => 'not-a-url',
            ]);

        $response->assertSessionHasErrors(['original_url']);
    }

    /**
     * Тест: пользователь может удалить свою ссылку.
     *
     * @return void
     */
    public function test_user_can_delete_own_link(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->delete("/dashboard/links/{$link->id}");

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('links', ['id' => $link->id]);
    }

    /**
     * Тест: пользователь не может удалить чужую ссылку.
     *
     * @return void
     */
    public function test_user_cannot_delete_others_link(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)
            ->delete("/dashboard/links/{$link->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('links', ['id' => $link->id]);
    }

    /**
     * Тест: пользователь может просматривать статистику своей ссылки.
     *
     * @return void
     */
    public function test_user_can_view_own_stats(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->get("/dashboard/links/{$link->id}/stats");

        $response->assertStatus(200);
        $response->assertSee('Статистика ссылки');
    }

    /**
     * Тест: пользователь не может просматривать статистику чужой ссылки.
     *
     * @return void
     */
    public function test_user_cannot_view_others_stats(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)
            ->get("/dashboard/links/{$link->id}/stats");

        $response->assertStatus(403);
    }
}
