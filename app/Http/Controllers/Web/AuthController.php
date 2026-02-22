<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Контроллер аутентификации.
 *
 * @package App\Http\Controllers\Web
 * @extends Controller
 */
class AuthController extends Controller
{

    /**
     * Показать форму регистрации.
     *
     * @return View
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Регистрация нового пользователя.
     *
     * @param RegisterRequest $request Валидированный запрос регистрации
     * @return RedirectResponse
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    /**
     * Показать форму входа.
     *
     * @return View
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }


    /**
     * Авторизация пользователя.
     *
     * @param LoginRequest $request Валидированный запрос входа
     * @return RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        if (!Auth::attempt($request->validated())) {
            return back()->withErrors([
                'email' => 'Неверный email или пароль.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Выход пользователя из системы.
     *
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
