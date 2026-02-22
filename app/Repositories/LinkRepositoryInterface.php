<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Link;
use Illuminate\Database\Eloquent\Collection;

/**
 * Интерфейс репозитория ссылок.
 *
 * @package App\Repositories
 */
interface LinkRepositoryInterface
{
    /**
     * Создать новую ссылку.
     *
     * @param array<string, mixed> $data Данные для создания ссылки
     * @return Link Созданная ссылка
     */
    public function create(array $data): Link;

    /**
     * Найти ссылку по короткому коду.
     *
     * @param string $code Короткий код
     * @return Link|null Найденная ссылка или null
     */
    public function findByCode(string $code): ?Link;

    /**
     * Найти ссылку по идентификатору.
     *
     * @param int $id Идентификатор ссылки
     * @return Link|null Найденная ссылка или null
     */
    public function findById(int $id): ?Link;

    /**
     * Получить список ссылок пользователя.
     *
     * @param int $userId Идентификатор пользователя
     * @return Collection<int, Link> Коллекция ссылок
     */
    public function findUsersList(int $userId): Collection;

    /**
     * Удалить ссылку по идентификатору.
     *
     * @param int $id Идентификатор ссылки
     * @return int
     */
    public function delete(int $id): int;
}