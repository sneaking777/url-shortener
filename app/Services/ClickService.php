<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ClickDTO;
use App\Models\Click;
use App\Repositories\ClickRepositoryInterface;

/**
 * Сервис для записи кликов.
 *
 * @package App\Services
 * @implements ClickServiceInterface
 */
class ClickService implements ClickServiceInterface
{
    /**
     * @param ClickRepositoryInterface $clickRepository Репозиторий кликов
     */
    public function __construct(
        private ClickRepositoryInterface $clickRepository,
    ) {}

    /**
     * {@inheritDoc}
     */
    public function recordClick(ClickDTO $dto): Click
    {
        return $this->clickRepository->create([
            'link_id' => $dto->linkId,
            'ip_address' => $dto->ipAddress,
            'user_agent' => $dto->userAgent,
            'referer' => $dto->referer,
            'clicked_at' => now(),
        ]);
    }
}
