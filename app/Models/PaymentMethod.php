<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasTranslations;

    public const DRIVERS = [
        'offline' => 'Hors ligne (paiement manuel)',
        'card_demo' => 'Carte bancaire (simulation)',
        'fedapay' => 'FedaPay (carte / Mobile Money)',
        'stripe' => 'Stripe (carte bancaire)',
        'paypal' => 'PayPal',
    ];

    /** Variables .env requises par passerelle (config/services.php). */
    public const GATEWAY_ENV = [
        'fedapay' => ['FEDAPAY_SECRET_KEY'],
        'stripe' => ['STRIPE_PUBLIC_KEY', 'STRIPE_SECRET_KEY', 'STRIPE_WEBHOOK_SECRET'],
        'paypal' => ['PAYPAL_CLIENT_ID', 'PAYPAL_CLIENT_SECRET'],
    ];

    /** Drivers dont le tunnel de paiement est réellement branché (stripe/paypal : configuration seulement). */
    public const IMPLEMENTED_DRIVERS = ['offline', 'card_demo', 'fedapay'];

    public function gatewayConfigured(): bool
    {
        return match ($this->driver) {
            'fedapay' => filled(config('services.fedapay.secret_key')),
            'stripe' => filled(config('services.stripe.secret_key')) && filled(config('services.stripe.public_key')),
            'paypal' => filled(config('services.paypal.client_id')) && filled(config('services.paypal.client_secret')),
            default => true,
        };
    }

    /** Utilisable au checkout : tunnel branché et clés présentes. */
    public function isAvailable(): bool
    {
        return in_array($this->driver, self::IMPLEMENTED_DRIVERS, true) && $this->gatewayConfigured();
    }

    /** Moyen de repli tant qu'aucun moyen de paiement n'est activé et configuré dans l'admin : la commande est enregistrée puis confirmée par l'équipe. */
    public const FALLBACK_CODE = 'on_confirmation';

    public static function fallback(): self
    {
        return new static([
            'code' => self::FALLBACK_CODE,
            'name' => __('Paiement à la confirmation'),
            'description' => __('Votre commande est enregistrée, puis notre équipe vous contacte pour confirmer la livraison et le règlement.'),
            'instructions' => __('Notre équipe vous contacte par e-mail ou par téléphone pour confirmer votre commande et vous indiquer les modalités de règlement.'),
            'driver' => 'offline',
            'fee' => 0,
        ]);
    }

    /** Moyens proposés au client : ceux activés et configurés dans l'admin, sinon le moyen de repli. */
    public static function forCheckout(): \Illuminate\Support\Collection
    {
        $methods = static::active()->get()->filter(fn (self $m) => $m->isAvailable())->values();

        return $methods->isNotEmpty() ? $methods : collect([self::fallback()]);
    }

    protected $fillable = ['code', 'name', 'description', 'instructions', 'driver', 'fee', 'translations', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['fee' => 'float', 'translations' => 'array', 'is_active' => 'boolean'];
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        return $this->translated('description');
    }

    public function getLocalizedInstructionsAttribute(): ?string
    {
        return $this->translated('instructions');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public static function labelFor(?string $code): string
    {
        $method = static::where('code', $code)->first();

        return $method?->localized_name ?? match ($code) {
            'card' => __('Carte bancaire'),
            'cash_on_delivery' => __('Paiement à la livraison'),
            self::FALLBACK_CODE => __('Paiement à la confirmation'),
            default => (string) $code,
        };
    }
}
