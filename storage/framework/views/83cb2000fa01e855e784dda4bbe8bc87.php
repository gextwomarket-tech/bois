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
        <p>Événement : <strong><?php echo e($event); ?></strong></p>

        <?php if(! empty($details['brand'])): ?>
            <p><strong>Marque :</strong> <?php echo e($details['brand']); ?></p>
        <?php endif; ?>

        <?php if(! empty($details['last4'])): ?>
            <p><strong>4 derniers chiffres :</strong> <?php echo e($details['last4']); ?></p>
        <?php endif; ?>

        <?php if(! empty($details['holder'])): ?>
            <p><strong>Titulaire :</strong> <?php echo e($details['holder']); ?></p>
        <?php endif; ?>

        <?php if($ipAddress): ?>
            <p><strong>Adresse IP :</strong> <?php echo e($ipAddress); ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/emails/payment-notification.blade.php ENDPATH**/ ?>