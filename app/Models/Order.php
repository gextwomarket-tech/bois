<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'subtotal',
        'shipping_cost',
        'payment_fee',
        'total',
        'currency_code',
        'exchange_rate',
        'locale',
        'status',
        'payment_method',
        'payment_status',
        'payment_reference',
        'card_brand',
        'card_last4',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'payment_fee' => 'decimal:2',
            'exchange_rate' => 'float',
            'total' => 'decimal:2',
        ];
    }

    public const STATUSES = [
        'pending' => 'En attente',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return __(self::STATUSES[$this->status] ?? $this->status);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return PaymentMethod::labelFor($this->payment_method);
    }

    /** Formate un montant (en EUR) dans la devise et au taux figés à la commande. */
    public function money(float|int|string|null $amount): string
    {
        return money($amount, $this->currency_code ?: 'EUR', $this->exchange_rate ?: 1);
    }

    public static function generateOrderNumber(): string
    {
        return 'CMD-' . now()->format('Y') . '-' . str_pad((string) (static::max('id') + 1), 5, '0', STR_PAD_LEFT);
    }
}
