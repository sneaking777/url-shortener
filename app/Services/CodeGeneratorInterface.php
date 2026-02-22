<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Интерфейс генератора коротких кодов.
 *
 * @package App\Services
 */
interface CodeGeneratorInterface
{
    /**
     * Сгенерировать уникальный короткий код.
     *
     * @return string Сгенерированный код
     */
    public function generate(): string;
}
