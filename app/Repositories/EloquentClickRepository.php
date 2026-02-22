<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Click;
use Illuminate\Database\Eloquent\Collection;

/**
 * Eloquent-реализация репозитория кликов.
 *
 * @package App\Repositories
 * @implements ClickRepositoryInterface
 */
class EloquentClickRepository implements ClickRepositoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function create(array $data): Click
    {
        return Click::create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function findByLinkId(int $linkId): Collection
    {
        return Click::where('link_id', $linkId)->get();
    }
}