<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Repositories\LinkRepositoryInterface;
use App\Services\RandomCodeGenerator;
use Mockery;
use PHPUnit\Framework\TestCase;

/**
 * Unit-тесты генератора коротких кодов.
 *
 * @package Tests\Unit\Services
 * @extends TestCase
 */
class RandomCodeGeneratorTest extends TestCase
{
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
     * Тест: код состоит из 6 символов.
     *
     * @return void
     */
    public function test_generate_returns_six_characters(): void
    {
        $linkRepository = Mockery::mock(LinkRepositoryInterface::class);
        $linkRepository->shouldReceive('findByCode')->andReturn(null);

        $generator = new RandomCodeGenerator($linkRepository);
        $code = $generator->generate();

        $this->assertEquals(6, strlen($code));
    }

    /**
     * Тест: код содержит только буквы и цифры.
     *
     * @return void
     */
    public function test_generate_returns_alphanumeric(): void
    {
        $linkRepository = Mockery::mock(LinkRepositoryInterface::class);
        $linkRepository->shouldReceive('findByCode')->andReturn(null);

        $generator = new RandomCodeGenerator($linkRepository);
        $code = $generator->generate();

        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{6}$/', $code);
    }

    /**
     * Тест: генератор повторяет попытку при дубликате кода.
     *
     * @return void
     */
    public function test_generate_retries_on_duplicate(): void
    {
        $linkRepository = Mockery::mock(LinkRepositoryInterface::class);
        $linkRepository->shouldReceive('findByCode')
            ->once()
            ->andReturn(new \App\Models\Link());
        $linkRepository->shouldReceive('findByCode')
            ->once()
            ->andReturn(null);

        $generator = new RandomCodeGenerator($linkRepository);
        $code = $generator->generate();

        $this->assertEquals(6, strlen($code));
    }
}
