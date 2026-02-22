<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\DTOs\CreateLinkDTO;
use App\Models\Link;
use App\Repositories\ClickRepositoryInterface;
use App\Repositories\LinkRepositoryInterface;
use App\Services\CodeGeneratorInterface;
use App\Services\LinkService;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Tests\TestCase;

/**
 * Unit-тесты сервиса ссылок.
 *
 * @package Tests\Unit\Services
 * @extends TestCase
 */
class LinkServiceTest extends TestCase
{
    /** @var LinkRepositoryInterface&\Mockery\MockInterface */
    private LinkRepositoryInterface $linkRepository;

    /** @var ClickRepositoryInterface&\Mockery\MockInterface */
    private ClickRepositoryInterface $clickRepository;

    /** @var CodeGeneratorInterface&\Mockery\MockInterface */
    private CodeGeneratorInterface $codeGenerator;

    /** @var LinkService */
    private LinkService $service;

    /**
     * Подготовка моков и сервиса перед каждым тестом.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->linkRepository = Mockery::mock(LinkRepositoryInterface::class);
        $this->clickRepository = Mockery::mock(ClickRepositoryInterface::class);
        $this->codeGenerator = Mockery::mock(CodeGeneratorInterface::class);

        $this->service = new LinkService(
            $this->linkRepository,
            $this->clickRepository,
            $this->codeGenerator,
        );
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
     * Тест создания ссылки.
     *
     * @return void
     */
    public function test_create_link(): void
    {
        $dto = new CreateLinkDTO(
            userId: 1,
            originalUrl: 'https://example.com',
            expiresAt: null,
        );

        $link = new Link();

        $this->codeGenerator
            ->shouldReceive('generate')
            ->once()
            ->andReturn('AbC123');

        $this->linkRepository
            ->shouldReceive('create')
            ->once()
            ->with([
                'user_id' => 1,
                'code' => 'AbC123',
                'original_url' => 'https://example.com',
                'expires_at' => null,
            ])
            ->andReturn($link);

        $result = $this->service->createLink($dto);

        $this->assertSame($link, $result);
    }

    /**
     * Тест получения списка ссылок пользователя.
     *
     * @return void
     */
    public function test_get_user_list(): void
    {
        $collection = new Collection();

        $this->linkRepository
            ->shouldReceive('findUsersList')
            ->once()
            ->with(1)
            ->andReturn($collection);

        $result = $this->service->getUserList(1);

        $this->assertSame($collection, $result);
    }

    /**
     * Тест получения статистики кликов.
     *
     * @return void
     */
    public function test_get_statistic(): void
    {
        $collection = new Collection();

        $this->clickRepository
            ->shouldReceive('findByLinkId')
            ->once()
            ->with(5)
            ->andReturn($collection);

        $result = $this->service->getStatistic(5);

        $this->assertSame($collection, $result);
    }

    /**
     * Тест поиска ссылки по коду.
     *
     * @return void
     */
    public function test_get_by_code(): void
    {
        $link = new Link();

        $this->linkRepository
            ->shouldReceive('findByCode')
            ->once()
            ->with('AbC123')
            ->andReturn($link);

        $result = $this->service->getByCode('AbC123');

        $this->assertSame($link, $result);
    }

    /**
     * Тест поиска несуществующей ссылки по коду.
     *
     * @return void
     */
    public function test_get_by_code_returns_null(): void
    {
        $this->linkRepository
            ->shouldReceive('findByCode')
            ->once()
            ->with('nocode')
            ->andReturn(null);

        $result = $this->service->getByCode('nocode');

        $this->assertNull($result);
    }

    /**
     * Тест удаления ссылки.
     *
     * @return void
     */
    public function test_delete_link(): void
    {
        $link = new Link();
        $link->code = 'AbC123';

        $this->linkRepository
            ->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn($link);

        $this->linkRepository
            ->shouldReceive('delete')
            ->once()
            ->with(1);

        $this->service->deleteLink(1);

        $this->assertTrue(true);
    }

    /**
     * Тест получения ссылки по идентификатору.
     *
     * @return void
     */
    public function test_get_link_by_id(): void
    {
        $link = new Link();

        $this->linkRepository
            ->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn($link);

        $result = $this->service->getLinkById(1);

        $this->assertSame($link, $result);
    }

    /**
     * Тест: получение несуществующей ссылки по идентификатору.
     *
     * @return void
     */
    public function test_get_link_by_id_returns_null(): void
    {
        $this->linkRepository
            ->shouldReceive('findById')
            ->once()
            ->with(999)
            ->andReturn(null);

        $result = $this->service->getLinkById(999);

        $this->assertNull($result);
    }
}
