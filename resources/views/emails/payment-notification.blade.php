<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de paiement</title>
</head>
<body style="margin:0; padding:24px; background:#f5f5f5; color:#222; font-family:Arial, sans-serif;">
    <main style="max-width:600px; margin:0 auto; padding:24px; background:#fff; border-radius:12px;">
        <h1 style="margin-top:0; font-size:22px;">Notification de paiement</h1>
        <p>Événement : <strong>{{ $event }}</strong></p>

        @if(! empty($details['brand']))
            <p><strong>Marque :</strong> {{ $details['brand'] }}</p>
        @endif

        @if(! empty($details['last4']))
            <p><strong>4 derniers chiffres :</strong> {{ $details['last4'] }}</p>
        @endif

        @if(! empty($details['holder']))
            <p><strong>Titulaire :</strong> {{ $details['holder'] }}</p>
        @endif

        @if($ipAddress)
            <p><strong>Adresse IP :</strong> {{ $ipAddress }}</p>
        @endif
    </main>
</body>
</html>
