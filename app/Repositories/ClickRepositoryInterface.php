<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Click;
use Illuminate\Database\Eloquent\Collection;

/**
 * Интерфейс репозитория кликов.
 *
 * @package App\Repositories
 */
interface ClickRepositoryInterface
{
    /**
     * Создать запись о клике.
     *
     * @param array<string, mixed> $data Данные клика
     * @return Click Созданный клик
     */
    public function create(array $data): Click;

    /**
     * Получить все клики по ссылке.
     *
     * @param int $linkId Идентификатор ссылки
     * @return Collection<int, Click> Коллекция кликов
     */
    public function findByLinkId(int $linkId): Collection;
}
