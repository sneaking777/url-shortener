<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTOs\ClickDTO;
use App\Services\LinkServiceInterface;
use Illuminate\Http\RedirectResponse;
use App\Jobs\RecordClickJob;

/**
 * Контроллер редиректа по короткому коду.
 *
 * @package App\Http\Controllers
 * @extends Controller
 */
class RedirectController extends Controller
{
    /**
     * @param LinkServiceInterface $linkService Сервис ссылок
     */
    public function __construct(
        private LinkServiceInterface $linkService,
    ) {}

    /**
     * Выполнить редирект по короткому коду.
     *
     * @param string $code Короткий код ссылки
     * @return RedirectResponse
     */
    public function __invoke(string $code): RedirectResponse
    {
        $link = $this->linkService->getByCode($code);

        if (!$link) {
            abort(404);
        }

        $dto = new ClickDTO(
            linkId: $link->id,
            ipAddress: request()->ip(),
            userAgent: request()->userAgent() ?? '',
            referer: request()->header('referer')
        );

        RecordClickJob::dispatch($dto);

        return redirect()->away($link->original_url);
    }
}
