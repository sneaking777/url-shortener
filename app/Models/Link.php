<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Click;
use App\Models\User;

/**
 * Модель короткой ссылки.
 *
 * @package App\Models
 * @extends Model
 *
 * @property int $id Идентификатор ссылки
 * @property int $user_id Идентификатор владельца
 * @property string $code Уникальный короткий код
 * @property string $original_url Оригинальный URL
 * @property \Illuminate\Support\Carbon|null $expires_at Срок действия ссылки
 * @property \Illuminate\Support\Carbon $created_at Дата создания
 * @property \Illuminate\Support\Carbon $updated_at Дата обновления
 *
 * @property-read User $user Владелец ссылки
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Click> $clicks Клики по ссылке
 */
class Link extends Model
{
    /** @use HasFactory<\Database\Factories\LinkFactory> */
    use HasFactory;

    /**
     * Поля, доступные для массового заполнения.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'code',
        'original_url',
        'expires_at',
    ];

    /**
     * Владелец ссылки.
     *
     * @return BelongsTo<User, self>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Клики по данной ссылке.
     *
     * @return HasMany<Click, self>
     */
    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    /**
     * Приведение типов атрибутов.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }    

}
