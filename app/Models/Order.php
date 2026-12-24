<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const PENDING = 'pending';
    public const CONFIRMED = 'confirmed';
    public const PREPARING = 'preparing';
    public const DELIVERING = 'delivering';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';

    public const STATUSES = [
        self::PENDING => 'Chờ xác nhận',
        self::CONFIRMED => 'Đã xác nhận',
        self::PREPARING => 'Đang chuẩn bị',
        self::DELIVERING => 'Đang giao',
        self::COMPLETED => 'Hoàn thành',
        self::CANCELLED => 'Đã hủy',
    ];

    /** Quy tắc chuyển trạng thái hợp lệ. */
    public const TRANSITIONS = [
        self::PENDING => [self::CONFIRMED, self::CANCELLED],
        self::CONFIRMED => [self::PREPARING, self::CANCELLED],
        self::PREPARING => [self::DELIVERING, self::CANCELLED],
        self::DELIVERING => [self::COMPLETED],
        self::COMPLETED => [],
        self::CANCELLED => [],
    ];

    protected $fillable = [
        'code', 'user_id', 'receiver_name', 'phone', 'address', 'note', 'subtotal',
        'shipping_fee', 'discount', 'total', 'coupon_code', 'payment_method', 'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeCompleted(Builder $q): Builder
    {
        return $q->where('status', self::COMPLETED);
    }

    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    /** Khách chỉ được hủy khi đơn còn chờ xác nhận. */
    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === self::PENDING;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::PENDING => 'warning',
            self::CONFIRMED, self::PREPARING => 'info',
            self::DELIVERING => 'primary',
            self::COMPLETED => 'success',
            self::CANCELLED => 'secondary',
            default => 'light',
        };
    }
}
