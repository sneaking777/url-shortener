<?php

declare(strict_types=1);

namespace App\DTOs;

/**
 * DTO для создания короткой ссылки.
 *
 * @package App\DTOs
 */
readonly class CreateLinkDTO
{
    /**
     * @param int $userId Идентификатор пользователя
     * @param string $originalUrl Оригинальный URL
     * @param string|null $expiresAt Срок действия ссылки
     */
    public function __construct(
        public int $userId,
        public string $originalUrl,
        public ?string $expiresAt,
    ) {}
}


