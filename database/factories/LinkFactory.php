<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Link;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели Link.
 *
 * @package Database\Factories
 * @extends Factory<Link>
 */
class LinkFactory extends Factory
{
    /**
     * Модель, к которой привязана фабрика.
     *
     * @var class-string<Link>
     */
    protected $model = Link::class;

    /**
     * Определение стандартных значений модели.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'code' => $this->faker->unique()->regexify('[A-Za-z0-9]{6}'),
            'original_url' => $this->faker->url(),
            'expires_at' => null,
        ];
    }
}
