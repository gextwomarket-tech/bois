<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0; padding:24px; background:#f2efe8; color:#14201a; font-family:Arial, sans-serif; line-height:1.5;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden;">
        <div style="background:#0b2a1f; color:#ffffff; padding:20px 24px; font-size:20px; font-weight:bold;">Chauffage <span style="color:#ffb020;">Berger</span></div>
        <?php if(config('app.prototype')): ?>
            <div style="background:#ffb020; color:#0b2a1f; padding:10px 24px; font-size:13px; font-weight:bold;"><?php echo e(__('Prototype de démonstration : aucune commande ne sera livrée et aucun paiement n\'est demandé.')); ?></div>
        <?php endif; ?>
        <div style="padding:24px;">
            <h1 style="margin:0 0 12px; font-size:22px;"><?php echo e(__('Nous avons bien reçu votre commande')); ?></h1>
            <p style="margin:0 0 16px;"><?php echo e(__('Bonjour :name', ['name' => $order->customer_name])); ?>,<br><?php echo e(__('Voici le récapitulatif de la commande :number.', ['number' => $order->order_number])); ?></p>

            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="padding:8px 0; border-bottom:1px solid #e5e2da;"><?php echo e($item->quantity); ?> × <?php echo e($item->product_name); ?></td>
                        <td style="padding:8px 0; border-bottom:1px solid #e5e2da; text-align:right; white-space:nowrap;"><?php echo e($order->money($item->line_total)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="padding:8px 0;"><?php echo e(__('Livraison')); ?></td>
                    <td style="padding:8px 0; text-align:right;"><?php echo e($order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite')); ?></td>
                </tr>
                <?php if($order->payment_fee > 0): ?>
                    <tr><td style="padding:8px 0;"><?php echo e(__('Frais de paiement')); ?></td><td style="padding:8px 0; text-align:right;"><?php echo e($order->money($order->payment_fee)); ?></td></tr>
                <?php endif; ?>
                <tr>
                    <td style="padding:10px 0; border-top:2px solid #12503a; font-weight:bold; font-size:16px;"><?php echo e(__('Total')); ?></td>
                    <td style="padding:10px 0; border-top:2px solid #12503a; text-align:right; font-weight:bold; font-size:16px; color:#12503a;"><?php echo e($order->money($order->total)); ?></td>
                </tr>
            </table>

            <p style="margin:16px 0;"><strong><?php echo e(__('Moyen de paiement')); ?> :</strong> <?php echo e($order->payment_method_label); ?><br>
                <strong><?php echo e(__('Adresse de livraison')); ?> :</strong> <?php echo e($order->shipping_address); ?>, <?php echo e($order->shipping_postal_code); ?> <?php echo e($order->shipping_city); ?></p>

            <p style="margin:24px 0;"><a href="<?php echo e(route('tracking.index', ['order_number' => $order->order_number, 'customer_email' => $order->customer_email])); ?>" style="background:#c2410c; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:999px; font-weight:bold; display:inline-block;"><?php echo e(__('Suivre ma commande')); ?></a></p>

            <p style="margin:0; font-size:13px; color:#55625b;"><?php echo e(__('Une question ? Répondez simplement à cet e-mail.')); ?></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/emails/order-confirmation.blade.php ENDPATH**/ ?>