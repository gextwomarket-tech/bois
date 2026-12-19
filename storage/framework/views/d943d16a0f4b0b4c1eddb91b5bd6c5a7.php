<?php
    $company = site('company_name') ?: config('app.name');
    $days = (int) (site('withdrawal_days') ?: 14);
    $shipping = money_base(\App\Http\Controllers\CheckoutController::SHIPPING_COST);
    $threshold = money_base(\App\Http\Controllers\CheckoutController::FREE_SHIPPING_THRESHOLD);
?>
<h2>1. Objet et champ d'application</h2>
<p>Les présentes conditions générales de vente régissent les ventes de produits (bois de chauffage, granulés, briquettes, allume-feu, accessoires et appareils de chauffage) conclues sur le site <?php echo e(parse_url(config('app.url'), PHP_URL_HOST)); ?> entre <?php echo e($company); ?> (« le Vendeur ») et toute personne passant commande (« le Client »). Passer commande implique l'acceptation sans réserve des présentes conditions.</p>

<h2>2. Produits et prix</h2>
<p>Les caractéristiques essentielles des produits sont présentées sur chaque fiche. Les prix sont indiqués en euros, toutes taxes comprises, hors frais de livraison. Ils peuvent être affichés dans une autre devise à titre indicatif ; le montant facturé est celui confirmé lors de la commande. Le Vendeur peut modifier ses prix à tout moment, les produits étant facturés au prix en vigueur au moment de la validation de la commande. Les offres sont valables dans la limite des stocks disponibles.</p>

<h2>3. Commande</h2>
<p>La commande est validée après remplissage du formulaire de commande et choix du moyen de paiement. Un e-mail de récapitulatif est envoyé à l'adresse indiquée. Le Vendeur peut refuser ou annuler une commande en cas de stock insuffisant, d'adresse de livraison inexploitable, de demande anormale ou de litige antérieur ; le Client en est alors informé et, le cas échéant, intégralement remboursé. Le suivi de commande est disponible à tout moment depuis la page « Suivi de commande ».</p>

<h2>4. Paiement</h2>
<p>Le paiement s'effectue selon les moyens proposés au moment de la commande. Lorsque aucun paiement en ligne n'est proposé, la commande est enregistrée puis confirmée par notre équipe, qui contacte le Client par e-mail ou téléphone pour convenir des modalités de règlement ; la commande n'est expédiée qu'après confirmation du règlement. Les paiements en ligne sont traités par des prestataires sécurisés : le Vendeur ne conserve aucune donnée bancaire complète.</p>

<h2>5. Livraison</h2>
<ul>
    <li><strong>Zones desservies :</strong> France et Europe. Les produits sont livrés à l'adresse indiquée par le Client lors de la commande.</li>
    <li><strong>Délai :</strong> <?php echo e(site('delivery_delay')); ?> à compter de la confirmation de la commande (et du règlement), sauf indication contraire sur la fiche produit. Ce délai est indicatif ; en cas de retard supérieur à 30 jours, le Client peut annuler la commande et être remboursé.</li>
    <li><strong>Frais de livraison :</strong> <?php echo e($shipping); ?> par commande, offerts dès <?php echo e($threshold); ?> d'achats. Des frais supplémentaires peuvent s'appliquer pour les produits volumineux ou certaines destinations ; ils sont alors indiqués avant la validation.</li>
    <li><strong>Réception :</strong> le Client ou une personne désignée doit être présent à l'adresse indiquée. Les produits volumineux (palettes, poêles) nécessitent un accès praticable pour le camion de livraison ; le Client doit signaler toute contrainte d'accès lors de la commande.</li>
    <li><strong>Transfert des risques :</strong> les risques de perte ou d'endommagement sont transférés au Client à la remise physique des produits.</li>
    <li><strong>Contrôle à réception :</strong> le Client vérifie l'état des colis en présence du livreur. En cas de produit manquant, abîmé ou non conforme, il émet des réserves précises sur le bon de livraison et en informe le Vendeur par e-mail sous 3 jours ouvrés à <a href="mailto:<?php echo e(site('email')); ?>"><?php echo e(site('email')); ?></a>, avec photos à l'appui.</li>
</ul>

<h2>6. Droit de rétractation</h2>
<p>Conformément au Code de la consommation, le Client consommateur dispose de <strong><?php echo e($days); ?> jours</strong> à compter de la réception des produits pour exercer son droit de rétractation, sans avoir à justifier de motif. Pour l'exercer, il informe le Vendeur de sa décision, de manière non équivoque, par e-mail à <a href="mailto:<?php echo e(site('email')); ?>"><?php echo e(site('email')); ?></a> ou par courrier à <?php echo e(site('company_address')); ?>, en indiquant son numéro de commande.</p>
<p>Le Client renvoie les produits au plus tard <?php echo e($days); ?> jours après avoir communiqué sa décision, dans leur emballage d'origine, non utilisés et en parfait état de revente. Les frais de retour sont à la charge du Client. Les produits volumineux ou palettisés dont le retour ne peut se faire par colis sont repris selon des modalités convenues avec notre service client.</p>
<p>Ne peuvent faire l'objet d'un retour : les produits descellés ou entamés qui ne peuvent être renvoyés pour des raisons d'hygiène ou de sécurité (granulés ouverts, allume-feu entamés, bois ayant été stocké ou utilisé), les produits personnalisés ou confectionnés selon les spécifications du Client, et les produits dont l'état résulte d'un mauvais usage.</p>

<h2>7. Remboursement</h2>
<ul>
    <li>En cas de rétractation, le Vendeur rembourse la totalité des sommes versées (prix des produits et frais de livraison standard) <strong>au plus tard <?php echo e($days); ?> jours</strong> après avoir été informé de la décision du Client. Le remboursement peut être différé jusqu'à la réception des produits ou jusqu'à la preuve de leur expédition.</li>
    <li>Le remboursement est effectué par le <strong>même moyen de paiement</strong> que celui utilisé pour la commande, sauf accord contraire du Client, sans frais pour lui.</li>
    <li>Seuls les frais de livraison standard sont remboursés ; les frais supplémentaires liés à un mode de livraison plus coûteux que celui proposé par défaut restent à la charge du Client.</li>
    <li>Un produit retourné endommagé ou ayant perdu de la valeur du fait de manipulations autres que celles nécessaires pour en établir la nature et le bon fonctionnement peut donner lieu à une réduction du remboursement.</li>
    <li>En cas de commande annulée par le Vendeur (rupture de stock, retard de livraison supérieur à 30 jours, impossibilité de livrer), le Client est remboursé de l'intégralité des sommes versées dans un délai de 14 jours.</li>
    <li>En cas de produit non conforme ou défectueux, le Client peut obtenir, selon le cas, le remplacement, la réparation ou le remboursement du produit, frais de retour pris en charge par le Vendeur.</li>
</ul>

<h2>8. Garanties légales</h2>
<p>Le Vendeur est tenu de la garantie légale de conformité (articles L.217-3 et suivants du Code de la consommation) et de la garantie des vices cachés (articles 1641 et suivants du Code civil). Le Client peut les faire valoir en contactant le service client. Le consommateur bénéficie, pour les biens, d'un délai de 2 ans à compter de la délivrance pour agir au titre de la garantie légale de conformité, sans avoir à prouver l'existence du défaut durant cette période.</p>

<h2>9. Responsabilité</h2>
<p>Le Vendeur n'est pas responsable de l'utilisation faite des produits en dehors de leur usage normal. Le Client veille notamment à utiliser le bois et les granulés dans des appareils adaptés et conformes, ramonés et entretenus. La responsabilité du Vendeur ne saurait être engagée en cas de force majeure ou de fait imprévisible et insurmontable d'un tiers.</p>

<h2>10. Données personnelles</h2>
<p>Le traitement des données personnelles du Client est décrit dans nos <a href="<?php echo e(route('legal')); ?>">mentions légales</a>.</p>

<h2>11. Service client</h2>
<p>Pour toute question ou réclamation : <a href="mailto:<?php echo e(site('email')); ?>"><?php echo e(site('email')); ?></a><?php if(site('phone')): ?> · <?php echo e(site('phone')); ?><?php endif; ?> · <?php echo e(site('company_address')); ?>.</p>

<h2>12. Médiation et droit applicable</h2>
<?php if($mediator = site('mediator')): ?>
    <p>En cas de litige non résolu avec notre service client, le Client consommateur peut recourir gratuitement au médiateur de la consommation suivant :</p>
    <p><?php echo nl2br(e($mediator)); ?></p>
<?php else: ?>
    <p>En cas de litige non résolu avec notre service client, le Client consommateur peut recourir gratuitement à un médiateur de la consommation. Il peut aussi utiliser la plateforme européenne de règlement en ligne des litiges : <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener noreferrer">ec.europa.eu/consumers/odr</a>.</p>
<?php endif; ?>
<p>Les présentes conditions sont soumises au droit français. À défaut de résolution amiable, les tribunaux français sont compétents, sous réserve des règles impératives protégeant le consommateur.</p>
<?php /**PATH C:\Users\Yotokod\Documents\bois\resources\views/legal/terms-fr.blade.php ENDPATH**/ ?>