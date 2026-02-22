<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\LinkRepositoryInterface;

/**
 * Генератор случайных коротких кодов.
 *
 * @package App\Services
 * @implements CodeGeneratorInterface
 */
class RandomCodeGenerator implements CodeGeneratorInterface
{
    /**
     * @param LinkRepositoryInterface $linkRepository Репозиторий ссылок для проверки уникальности
     */
    public function __construct(
        private LinkRepositoryInterface $linkRepository,
    ) {}

    /**
     * {@inheritDoc}
     */
    public function generate(): string
    {
        do {
            $code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
        } while ($this->linkRepository->findByCode($code) !== null);

        return $code;
    }
}
