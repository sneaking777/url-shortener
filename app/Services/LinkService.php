<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateLinkDTO;
use App\Models\Link;
use App\Repositories\LinkRepositoryInterface;
use App\Repositories\ClickRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Сервис для работы со ссылками.
 *
 * @package App\Services
 * @implements LinkServiceInterface
 */
class LinkService implements LinkServiceInterface
{
    /**
     * @param LinkRepositoryInterface $linkRepository Репозиторий ссылок
     * @param ClickRepositoryInterface $clickRepository Репозиторий кликов
     * @param CodeGeneratorInterface $codeGenerator Генератор коротких кодов
     */
    public function __construct(
        private LinkRepositoryInterface $linkRepository,
        private ClickRepositoryInterface $clickRepository,
        private CodeGeneratorInterface $codeGenerator,
    ) {}

    /**
     * {@inheritDoc}
     */
    public function createLink(CreateLinkDTO $dto): Link
    {
        $code = $this->codeGenerator->generate();

        return $this->linkRepository->create([
            'user_id' => $dto->userId,
            'code' => $code,
            'original_url' => $dto->originalUrl,
            'expires_at' => $dto->expiresAt,
        ]);
    }

    /**
     * {@inheritDoc}
     */
    public function getUserList(int $userId): Collection
    {
        return $this->linkRepository->findUsersList($userId);
    }

    /**
     * {@inheritDoc}
     */
    public function getStatistic(int $linkId): Collection
    {
        return $this->clickRepository->findByLinkId($linkId);
    }

    /**
     * {@inheritDoc}
     */
    public function deleteLink(int $linkId): void
    {
        $link = $this->linkRepository->findById($linkId);

        if ($link) {
            Cache::forget("link:{$link->code}");
        }

        $this->linkRepository->delete($linkId);
    }

    /**
     * {@inheritDoc}
     */
    public function getByCode(string $code): ?Link
    {
        return Cache::remember("link:{$code}", 3600, fn() => $this->linkRepository->findByCode($code));
    }

    /**
     * {@inheritDoc}
     */
    public function getLinkById(int $id): ?Link
    {
        return $this->linkRepository->findById($id);
    }
}
