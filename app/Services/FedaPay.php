<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Client minimal de l'API FedaPay (https://docs.fedapay.com).
 * Les données de carte ne transitent JAMAIS par ce serveur : le client saisit sa carte
 * sur la page de paiement sécurisée FedaPay (token/url), et nous vérifions le résultat
 * côté serveur en relisant la transaction avec la clé secrète.
 */
class FedaPay
{
    public static function configured(): bool
    {
        return filled(config('services.fedapay.secret_key'));
    }

    private function http(): PendingRequest
    {
        if (! self::configured()) {
            throw new RuntimeException('FedaPay non configuré (FEDAPAY_SECRET_KEY manquant).');
        }

        $base = config('services.fedapay.environment') === 'live'
            ? 'https://api.fedapay.com/v1'
            : 'https://sandbox-api.fedapay.com/v1';

        return Http::baseUrl($base)
            ->withToken(config('services.fedapay.secret_key'))
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    /** Montant entier dans la devise FedaPay (XOF) à partir du total en euros de la commande. */
    public function amountFor(Order $order): int
    {
        return (int) round((float) $order->total * (float) config('services.fedapay.xof_per_eur'));
    }

    /** Crée la transaction (si besoin) puis retourne l'URL de paiement sécurisée. */
    public function paymentUrl(Order $order, string $callbackUrl): string
    {
        if (! $order->payment_reference) {
            [$first, $last] = array_pad(explode(' ', trim($order->customer_name), 2), 2, '');

            $response = $this->http()->post('/transactions', [
                'description' => "Commande {$order->order_number}",
                'amount' => $this->amountFor($order),
                'currency' => ['iso' => config('services.fedapay.currency')],
                'callback_url' => $callbackUrl,
                'custom_metadata' => ['order_number' => $order->order_number],
                'customer' => array_filter([
                    'firstname' => $first,
                    'lastname' => $last ?: $first,
                    'email' => $order->customer_email,
                ]),
            ])->throw();

            $id = $this->extract($response->json(), 'id');
            if (! $id) {
                throw new RuntimeException('Réponse FedaPay invalide (id manquant).');
            }
            $order->update(['payment_reference' => (string) $id]);
        }

        $token = $this->http()->post("/transactions/{$order->payment_reference}/token")->throw()->json();
        $url = $token['url'] ?? null;

        if (! $url) {
            throw new RuntimeException('Réponse FedaPay invalide (url manquante).');
        }

        return $url;
    }

    /** Relit la transaction chez FedaPay : source de vérité (jamais le paramètre d'URL). */
    public function transaction(string $id): array
    {
        $json = $this->http()->get("/transactions/{$id}")->throw()->json();

        return $this->extract($json) ?? [];
    }

    /** L'API enveloppe la ressource : {"v1/transaction": {...}} ou {"transaction": {...}}. */
    private function extract(?array $json, ?string $key = null): mixed
    {
        $json ??= [];
        $resource = $json['v1/transaction'] ?? $json['transaction'] ?? $json;

        return $key ? ($resource[$key] ?? null) : $resource;
    }
}
