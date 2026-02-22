<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateLinkDTO;
use App\Models\Link;
use Illuminate\Database\Eloquent\Collection;

/**
 * Интерфейс сервиса ссылок.
 *
 * @package App\Services
 */
interface LinkServiceInterface
{
    /**
     * Создать короткую ссылку.
     *
     * @param CreateLinkDTO $dto Данные для создания ссылки
     * @return Link Созданная ссылка
     */
    public function createLink(CreateLinkDTO $dto): Link;

    /**
     * Получить список ссылок пользователя.
     *
     * @param int $userId Идентификатор пользователя
     * @return Collection<int, Link> Коллекция ссылок
     */
    public function getUserList(int $userId): Collection;

    /**
     * Получить статистику кликов по ссылке.
     *
     * @param int $linkId Идентификатор ссылки
     * @return Collection<int, \App\Models\Click> Коллекция кликов
     */
    public function getStatistic(int $linkId): Collection;

    /**
     * Удалить ссылку.
     *
     * @param int $linkId Идентификатор ссылки
     * @return void
     */
    public function deleteLink(int $linkId): void;

    /**
     * Найти ссылку по короткому коду.
     *
     * @param string $code Короткий код
     * @return Link|null Найденная ссылка или null
     */
    public function getByCode(string $code): ?Link;

    /**
     * Найти ссылку по идентификатору.
     *
     * @param int $id Идентификатор ссылки
     * @return Link|null Найденная ссылка или null
     */
    public function getLinkById(int $id): ?Link;
}
