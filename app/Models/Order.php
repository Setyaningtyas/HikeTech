<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $order_number
 * @property string $total
 * @property string $payment_status
 * @property string $status
 * @property string $shipping_address
 * @property Carbon|null $paid_at
 * @property-read User $user
 * @property-read Collection<int, OrderItem> $items
 */
class Order extends Model
{
    public const PAYMENT_UNPAID = 'belum_dibayar';

    public const PAYMENT_PAID = 'dibayar';

    public const STATUS_UNPAID = 'belum_dibayar';

    public const STATUS_PROCESSING = 'diproses';

    public const STATUS_SHIPPED = 'dikirim';

    public const STATUS_COMPLETED = 'selesai';

    public const STATUS_CANCELLED = 'dibatalkan';

    protected $fillable = [
        'order_number',
        'user_id',
        'total',
        'payment_status',
        'status',
        'shipping_address',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
