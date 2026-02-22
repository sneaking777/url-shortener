<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Link;
use Illuminate\Database\Eloquent\Collection;

/**
 * Eloquent-реализация репозитория ссылок.
 *
 * @package App\Repositories
 * @implements LinkRepositoryInterface
 */
class EloquentLinkRepository implements LinkRepositoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function create(array $data): Link
    {
        return Link::create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function findByCode(string $code): ?Link
    {
        return Link::where('code', $code)->first();
    }

    /**
     * {@inheritDoc}
     */
    public function findById(int $id): ?Link
    {
        return Link::find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function findUsersList(int $userId): Collection
    {
        return Link::where('user_id', $userId)
            ->withCount('clicks')
            ->latest()
            ->get();
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int $id): int
    {
        return Link::destroy($id);
    }
} 
