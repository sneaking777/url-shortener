<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на создание короткой ссылки.
 *
 * @package App\Http\Requests
 * @extends FormRequest
 */
class CreateLinkRequest extends FormRequest
{
    /**
     * Авторизация запроса.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'original_url' => ['required', 'url', 'max:2048'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }
}
