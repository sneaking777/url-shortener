<?php

declare(strict_types=1);

namespace App\DTOs;

/**
 * DTO для записи клика по ссылке.
 *
 * @package App\DTOs
 */
readonly class ClickDTO
{
    /**
     * @param int $linkId Идентификатор ссылки
     * @param string $ipAddress IP-адрес посетителя
     * @param string $userAgent Браузер посетителя
     * @param string|null $referer Источник перехода
     */
    public function __construct(
        public int $linkId,
        public string $ipAddress,
        public string $userAgent,
        public ?string $referer,
    ) {}
}


