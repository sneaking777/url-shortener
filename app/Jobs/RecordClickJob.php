<?php

declare(strict_types=1);

namespace App\Jobs;

use App\DTOs\ClickDTO;
use App\Services\ClickServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Job для асинхронной записи клика в БД.
 *
 * @package App\Jobs
 * @implements ShouldQueue
 */
class RecordClickJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param ClickDTO $dto Данные клика
     */
    public function __construct(
        private ClickDTO $dto,
    ) {}

    /**
     * Обработка Job — запись клика через сервис.
     *
     * @param ClickServiceInterface $clickService Сервис кликов
     * @return void
     */
    public function handle(ClickServiceInterface $clickService): void
    {
        $clickService->recordClick($this->dto);
    }
}