<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PaymentNotificationMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class PaymentNotificationController extends Controller
{
    public function notify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event'  => ['required', Rule::in(PaymentNotificationMail::EVENTS)],
            'brand'  => ['nullable', 'string', 'max:20'],
            'last4'  => ['nullable', 'digits:4'],
            'holder' => ['nullable', 'string', 'max:100'],
        ]);

        $admin = config('mail.admin_address');

        if (! $admin) {
            report(new \RuntimeException('ADMIN_EMAIL non configuré.'));

            return response()->json(['message' => "Configuration e-mail manquante."], 500);
        }

        try {
            // Envoi synchrone : le spinner du popup reflète l'envoi réel.
            Mail::to($admin)->send(new PaymentNotificationMail(
                $data['event'],
                $data,
                $request->ip(),
            ));
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => "Impossible d'envoyer la notification. Réessayez."], 500);
        }

        return response()->json(['sent' => true]);
    }
}
