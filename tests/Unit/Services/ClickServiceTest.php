<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\DTOs\ClickDTO;
use App\Models\Click;
use App\Repositories\ClickRepositoryInterface;
use App\Services\ClickService;
use Mockery;
use PHPUnit\Framework\TestCase;

/**
 * Unit-тесты сервиса кликов.
 *
 * @package Tests\Unit\Services
 * @extends TestCase
 */
class ClickServiceTest extends TestCase
{
    /** @var ClickRepositoryInterface&\Mockery\MockInterface */
    private ClickRepositoryInterface $clickRepository;

    /** @var ClickService */
    private ClickService $service;

    /**
     * Подготовка моков и сервиса перед каждым тестом.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->clickRepository = Mockery::mock(ClickRepositoryInterface::class);
        $this->service = new ClickService($this->clickRepository);
    }

    /**
     * Очистка моков после каждого теста.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Тест записи клика.
     *
     * @return void
     */
    public function test_record_click(): void
    {
        $dto = new ClickDTO(
            linkId: 1,
            ipAddress: '127.0.0.1',
            userAgent: 'Mozilla/5.0',
            referer: 'https://google.com',
        );

        $click = new Click();

        $this->clickRepository
            ->shouldReceive('create')
            ->once()
            ->andReturn($click);

        $result = $this->service->recordClick($dto);

        $this->assertSame($click, $result);
    }

    /**
     * Тест записи клика без referer.
     *
     * @return void
     */
    public function test_record_click_with_null_referer(): void
    {
        $dto = new ClickDTO(
            linkId: 1,
            ipAddress: '127.0.0.1',
            userAgent: 'Mozilla/5.0',
            referer: null,
        );

        $click = new Click();

        $this->clickRepository
            ->shouldReceive('create')
            ->once()
            ->andReturn($click);

        $result = $this->service->recordClick($dto);

        $this->assertSame($click, $result);
    }
}
