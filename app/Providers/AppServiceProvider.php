<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\LinkRepositoryInterface;
use App\Repositories\EloquentLinkRepository;
use App\Repositories\ClickRepositoryInterface;
use App\Repositories\EloquentClickRepository;
use App\Services\LinkServiceInterface;
use App\Services\LinkService;
use App\Services\ClickServiceInterface;
use App\Services\ClickService;
use App\Services\CodeGeneratorInterface;
use App\Services\RandomCodeGenerator;

/**
 * Провайдер приложения.
 *
 * Привязка интерфейсов к реализациям для DI-контейнера.
 *
 * @package App\Providers
 * @extends ServiceProvider
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Регистрация сервисов приложения.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(LinkRepositoryInterface::class, EloquentLinkRepository::class);
        $this->app->bind(ClickRepositoryInterface::class, EloquentClickRepository::class);
        $this->app->bind(LinkServiceInterface::class, LinkService::class);
        $this->app->bind(ClickServiceInterface::class, ClickService::class);
        $this->app->bind(CodeGeneratorInterface::class, RandomCodeGenerator::class);
    }

    /**
     * Инициализация сервисов приложения.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }
}
