<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTOs\CreateLinkDTO;
use App\Http\Requests\CreateLinkRequest;
use App\Services\LinkServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Контроллер управления ссылками.
 *
 * @package App\Http\Controllers
 * @extends Controller
 */
class LinkController extends Controller
{
    /**
     * @param LinkServiceInterface $linkService Сервис ссылок
     */
    public function __construct(
        private LinkServiceInterface $linkService,
    ) {}

    /**
     * Создать короткую ссылку.
     *
     * @param CreateLinkRequest $request Валидированный запрос
     * @return JsonResponse
     */
    public function store(CreateLinkRequest $request): JsonResponse
    {
        $dto = new CreateLinkDTO(
            userId: $request->user()->id,
            originalUrl: $request->validated('original_url'),
            expiresAt: $request->validated('expires_at'),
        );

        $link = $this->linkService->createLink($dto);

        return response()->json($link, 201);
    }

    /**
     * Получить список ссылок текущего пользователя.
     *
     * @param Request $request HTTP-запрос
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $links = $this->linkService->getUserList($request->user()->id);

        return response()->json($links);
    }

    /**
     * Получить статистику кликов по ссылке.
     *
     * @param int $id Идентификатор ссылки
     * @return JsonResponse
     */
    public function stats(int $id): JsonResponse
    {
        $clicks = $this->linkService->getStatistic($id);

        return response()->json($clicks);
    }

    /**
     * Удалить ссылку.
     *
     * @param int $id Идентификатор ссылки
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->linkService->deleteLink($id);

        return response()->json(null, 204);
    }
}
