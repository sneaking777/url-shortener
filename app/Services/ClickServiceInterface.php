<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ClickDTO;
use App\Models\Click;

/**
 * Интерфейс сервиса кликов.
 *
 * @package App\Services
 */
interface ClickServiceInterface
{
    /**
     * Записать клик по ссылке.
     *
     * @param ClickDTO $dto Данные клика
     * @return Click Созданный клик
     */
    public function recordClick(ClickDTO $dto): Click;
}
