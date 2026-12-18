<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0; padding:24px; background:#f2efe8; color:#14201a; font-family:Arial, sans-serif; line-height:1.5;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden;">
        <div style="background:#0b2a1f; color:#ffffff; padding:20px 24px; font-size:20px; font-weight:bold;">{{ config('app.name') }}</div>
        @if(prototype_mode())
            <div style="background:#ffb020; color:#0b2a1f; padding:10px 24px; font-size:13px; font-weight:bold;">{{ __(':label de démonstration : aucune commande ne sera livrée et aucun paiement n\'est demandé.', ['label' => site('prototype_label')]) }}</div>
        @endif
        <div style="padding:24px;">
            <h1 style="margin:0 0 12px; font-size:22px;">{{ __('Nous avons bien reçu votre commande') }}</h1>
            <p style="margin:0 0 16px;">{{ __('Bonjour :name', ['name' => $order->customer_name]) }},<br>{{ __('Voici le récapitulatif de la commande :number.', ['number' => $order->order_number]) }}</p>

            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                @foreach($order->items as $item)
                    <tr>
                        <td style="padding:8px 0; border-bottom:1px solid #e5e2da;">{{ $item->quantity }} × {{ $item->product_name }}</td>
                        <td style="padding:8px 0; border-bottom:1px solid #e5e2da; text-align:right; white-space:nowrap;">{{ $order->money($item->line_total) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="padding:8px 0;">{{ __('Livraison') }}</td>
                    <td style="padding:8px 0; text-align:right;">{{ $order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite') }}</td>
                </tr>
                @if($order->payment_fee > 0)
                    <tr><td style="padding:8px 0;">{{ __('Frais de paiement') }}</td><td style="padding:8px 0; text-align:right;">{{ $order->money($order->payment_fee) }}</td></tr>
                @endif
                <tr>
                    <td style="padding:10px 0; border-top:2px solid #12503a; font-weight:bold; font-size:16px;">{{ __('Total') }}</td>
                    <td style="padding:10px 0; border-top:2px solid #12503a; text-align:right; font-weight:bold; font-size:16px; color:#12503a;">{{ $order->money($order->total) }}</td>
                </tr>
            </table>

            <p style="margin:16px 0;"><strong>{{ __('Moyen de paiement') }} :</strong> {{ $order->payment_method_label }}<br>
                <strong>{{ __('Adresse de livraison') }} :</strong> {{ $order->shipping_address }}, {{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>

            <p style="margin:24px 0;"><a href="{{ route('tracking.index', ['order_number' => $order->order_number, 'customer_email' => $order->customer_email]) }}" style="background:#c2410c; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:999px; font-weight:bold; display:inline-block;">{{ __('Suivre ma commande') }}</a></p>

            <p style="margin:0; font-size:13px; color:#55625b;">{{ __('Une question ? Répondez simplement à cet e-mail.') }}</p>
        </div>
    </div>
</body>
</html>
