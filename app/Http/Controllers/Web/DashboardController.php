<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateLinkRequest;
use App\DTOs\CreateLinkDTO;
use App\Services\LinkServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Веб-контроллер дашборда.
 *
 * Отвечает за отображение списка ссылок,
 * создание/удаление ссылок и просмотр статистики.
 *
 * @package App\Http\Controllers\Web
 * @extends Controller
 */
class DashboardController extends Controller
{
    /**
     * @param LinkServiceInterface $linkService Сервис ссылок
     */
    public function __construct(
        private LinkServiceInterface $linkService,
    ) {}

    /**
     * Показать дашборд со списком ссылок пользователя.
     *
     * @param Request $request HTTP-запрос
     * @return View
     */
    public function index(Request $request): View
    {
        $links = $this->linkService->getUserList($request->user()->id);

        return view('dashboard.index', compact('links'));
    }

    /**
     * Создать новую короткую ссылку.
     *
     * @param CreateLinkRequest $request Валидированный запрос
     * @return RedirectResponse
     */
    public function store(CreateLinkRequest $request): RedirectResponse
    {
        $dto = new CreateLinkDTO(
            userId: $request->user()->id,
            originalUrl: $request->validated('original_url'),
            expiresAt: $request->validated('expires_at'),
        );

        $link = $this->linkService->createLink($dto);

        return redirect()->route('dashboard')
            ->with('success', 'Ссылка создана: ' . url($link->code));
    }

    /**
     * Удалить ссылку.
     *
     * @param Request $request HTTP-запрос
     * @param int $id Идентификатор ссылки
     * @return RedirectResponse
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $link = $this->linkService->getLinkById($id);

        if (!$link || $link->user_id !== $request->user()->id) {
            abort(403);
        }

        $this->linkService->deleteLink($id);

        return redirect()->route('dashboard')
            ->with('success', 'Ссылка удалена.');
    }

    /**
     * Показать статистику кликов по ссылке.
     *
     * @param Request $request HTTP-запрос
     * @param int $id Идентификатор ссылки
     * @return View
     */
    public function stats(Request $request, int $id): View
    {
        $link = $this->linkService->getLinkById($id);

        if (!$link || $link->user_id !== $request->user()->id) {
            abort(403);
        }

        $clicks = $this->linkService->getStatistic($id);

        return view('dashboard.stats', compact('link', 'clicks'));
    }
}
