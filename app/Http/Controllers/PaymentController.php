<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Services\FedaPay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentController extends Controller
{
    /** Envoie le client vers la page de paiement sécurisée FedaPay (aussi utilisé pour réessayer). */
    public function start(Order $order, FedaPay $fedapay)
    {
        $this->authorizeOrder($order);

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.confirmation', $order);
        }

        try {
            // Une nouvelle tentative repart d'une transaction neuve si la précédente a échoué.
            if ($order->payment_status === 'failed') {
                $order->update(['payment_reference' => null, 'payment_status' => 'pending']);
            }

            return redirect()->away($fedapay->paymentUrl($order, route('payment.fedapay.return', $order)));
        } catch (Throwable $e) {
            Log::error('FedaPay start failed', ['order' => $order->order_number, 'error' => $e->getMessage()]);

            return redirect()->route('checkout.confirmation', $order)
                ->with('error', __('Le paiement en ligne est momentanément indisponible. Réessayez dans quelques instants.'));
        }
    }

    /** Retour navigateur après paiement : on vérifie côté serveur, on ne fait pas confiance à l'URL. */
    public function back(Order $order, FedaPay $fedapay)
    {
        $this->authorizeOrder($order);
        $this->syncFromGateway($order, $fedapay);

        return redirect()->route('checkout.confirmation', $order);
    }

    /** Webhook FedaPay : on ne lit que l'identifiant, puis on relit la transaction avec la clé secrète. */
    public function webhook(Request $request, FedaPay $fedapay)
    {
        $id = data_get($request->all(), 'entity.id') ?? data_get($request->all(), 'id');
        $order = $id ? Order::where('payment_reference', (string) $id)->first() : null;

        if ($order) {
            $this->syncFromGateway($order, $fedapay);
        }

        return response()->json(['received' => true]);
    }

    private function syncFromGateway(Order $order, FedaPay $fedapay): void
    {
        if (! $order->payment_reference || $order->payment_status === 'paid') {
            return;
        }

        try {
            $tx = $fedapay->transaction($order->payment_reference);
        } catch (Throwable $e) {
            Log::error('FedaPay verify failed', ['order' => $order->order_number, 'error' => $e->getMessage()]);

            return;
        }

        $status = $tx['status'] ?? null;

        if (in_array($status, ['approved', 'transferred'], true) && (int) ($tx['amount'] ?? 0) === $fedapay->amountFor($order)) {
            $order->update(['payment_status' => 'paid']);
            ActivityLog::log('payment_received', "Paiement FedaPay reçu pour {$order->order_number}");
        } elseif (in_array($status, ['declined', 'canceled', 'refunded'], true)) {
            $order->update(['payment_status' => 'failed']);
            ActivityLog::log('payment_failed', "Paiement FedaPay {$status} pour {$order->order_number}");
        }
    }

    private function authorizeOrder(Order $order): void
    {
        $owns = auth()->check() && $order->user_id === auth()->id();
        abort_unless($owns || session('last_order_id') === $order->id, 403);
    }
}
