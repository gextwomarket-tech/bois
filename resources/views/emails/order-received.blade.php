<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0; padding:24px; background:#f2efe8; color:#14201a; font-family:Arial, sans-serif; line-height:1.5;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden;">
        <div style="background:#0b2a1f; color:#ffffff; padding:20px 24px; font-size:20px; font-weight:bold;">{{ config('app.name') }} <span style="color:#ffb020;">· Nouvelle commande</span></div>
        <div style="padding:24px;">
            <h1 style="margin:0 0 12px; font-size:22px;">Commande {{ $order->order_number }}</h1>
            <p style="margin:0 0 16px;">Une commande vient d'être passée sur la boutique. Pour la traiter, répondez directement à cet e-mail (le client est en copie de réponse) ou ouvrez-la dans le tableau de bord.</p>

            <table style="width:100%; border-collapse:collapse; font-size:14px; margin-bottom:16px;">
                <tr><td style="padding:6px 0; width:150px; color:#55625b;">Client</td><td style="padding:6px 0;"><strong>{{ $order->customer_name }}</strong></td></tr>
                <tr><td style="padding:6px 0; color:#55625b;">E-mail</td><td style="padding:6px 0;"><a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></td></tr>
                <tr><td style="padding:6px 0; color:#55625b;">Téléphone</td><td style="padding:6px 0;">{{ $order->customer_phone ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0; color:#55625b;">Livraison</td><td style="padding:6px 0;">{{ $order->shipping_address }}, {{ $order->shipping_postal_code }} {{ $order->shipping_city }}</td></tr>
                <tr><td style="padding:6px 0; color:#55625b;">Paiement</td><td style="padding:6px 0;">{{ $order->payment_method_label }} ({{ $order->payment_status }})</td></tr>
                @if($order->notes)<tr><td style="padding:6px 0; color:#55625b;">Remarque</td><td style="padding:6px 0;">{{ $order->notes }}</td></tr>@endif
            </table>

            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                @foreach($order->items as $item)
                    <tr>
                        <td style="padding:8px 0; border-bottom:1px solid #e5e2da;">{{ $item->quantity }} × {{ $item->product_name }}@if($item->product_sku) <span style="color:#55625b;">({{ $item->product_sku }})</span>@endif</td>
                        <td style="padding:8px 0; border-bottom:1px solid #e5e2da; text-align:right; white-space:nowrap;">{{ $order->money($item->line_total) }}</td>
                    </tr>
                @endforeach
                <tr><td style="padding:8px 0;">Livraison</td><td style="padding:8px 0; text-align:right;">{{ $order->shipping_cost > 0 ? $order->money($order->shipping_cost) : 'Gratuite' }}</td></tr>
                <tr>
                    <td style="padding:10px 0; border-top:2px solid #12503a; font-weight:bold; font-size:16px;">Total</td>
                    <td style="padding:10px 0; border-top:2px solid #12503a; text-align:right; font-weight:bold; font-size:16px; color:#12503a;">{{ $order->money($order->total) }}</td>
                </tr>
            </table>

            <p style="margin:24px 0 0;"><a href="{{ route('admin.orders.show', $order) }}" style="background:#c2410c; color:#ffffff; text-decoration:none; padding:12px 20px; border-radius:999px; font-weight:bold; display:inline-block;">Ouvrir dans le tableau de bord</a></p>
        </div>
    </div>
</body>
</html>
