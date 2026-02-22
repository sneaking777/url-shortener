<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature-тесты контроллера редиректов.
 *
 * @package Tests\Feature
 * @extends TestCase
 */
class RedirectControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест: редирект по короткому коду.
     *
     * @return void
     */
    public function test_redirect_by_code(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create([
            'user_id' => $user->id,
            'code' => 'AbC123',
            'original_url' => 'https://example.com',
        ]);

        $response = $this->get('/AbC123');

        $response->assertRedirect('https://example.com');
    }

    /**
     * Тест: 404 при несуществующем коде.
     *
     * @return void
     */
    public function test_redirect_returns_404_for_invalid_code(): void
    {
        $response = $this->get('/nocode');

        $response->assertStatus(404);
    }
}
