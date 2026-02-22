<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Link;

/**
 * Модель клика по короткой ссылке.
 *
 * @package App\Models
 * @extends Model
 *
 * @property int $id Идентификатор клика
 * @property int $link_id Идентификатор ссылки
 * @property string $ip_address IP-адрес посетителя
 * @property string $user_agent Браузер посетителя
 * @property string|null $referer Источник перехода
 * @property string $clicked_at Время клика
 *
 * @property-read Link $link Ссылка, по которой был клик
 */
class Click extends Model
{
    /**
     * Отключение автоматических временных меток (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Поля, доступные для массового заполнения.
     *
     * @var list<string>
     */
    protected $fillable = [
        'link_id',
        'ip_address',
        'user_agent',
        'referer',
        'clicked_at',
    ];

    /**
     * Ссылка, по которой был совершён клик.
     *
     * @return BelongsTo<Link, self>
     */
    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }

}
