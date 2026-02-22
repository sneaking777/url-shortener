<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature-тесты веб-контроллера аутентификации.
 *
 * @package Tests\Feature
 * @extends TestCase
 */
class WebAuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест: гость видит страницу регистрации.
     *
     * @return void
     */
    public function test_guest_can_see_register_page(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Регистрация');
    }

    /**
     * Тест: гость может зарегистрироваться.
     *
     * @return void
     */
    public function test_guest_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    /**
     * Тест: валидация при регистрации.
     *
     * @return void
     */
    public function test_register_validates_input(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    /**
     * Тест: гость видит страницу логина.
     *
     * @return void
     */
    public function test_guest_can_see_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Вход');
    }

    /**
     * Тест: гость может войти.
     *
     * @return void
     */
    public function test_guest_can_login(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Тест: логин с неверными данными.
     *
     * @return void
     */
    public function test_login_fails_with_wrong_credentials(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Тест: пользователь может выйти.
     *
     * @return void
     */
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * Тест: авторизованный пользователь перенаправляется с логина на дашборд.
     *
     * @return void
     */
    public function test_authenticated_user_redirected_from_login(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect('/dashboard');
    }

    /**
     * Тест: авторизованный пользователь перенаправляется с регистрации на дашборд.
     *
     * @return void
     */
    public function test_authenticated_user_redirected_from_register(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/register');

        $response->assertRedirect('/dashboard');
    }
}
