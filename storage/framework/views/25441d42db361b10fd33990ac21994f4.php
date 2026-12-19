<?php
    $company = site('company_name') ?: config('app.name');
?>
<h2>1. Éditeur du site</h2>
<p>Le site <strong><?php echo e(parse_url(config('app.url'), PHP_URL_HOST)); ?></strong> est édité par <strong><?php echo e($company); ?></strong><?php if(site('legal_form')): ?>, <?php echo e(site('legal_form')); ?><?php endif; ?>, dont le siège est situé <?php echo e(site('company_address')); ?><?php if(site('siret')): ?> (SIRET <?php echo e(site('siret')); ?>)<?php endif; ?> <?php if(site('vat_number')): ?>, n° de TVA <?php echo e(site('vat_number')); ?><?php endif; ?>.</p>
<p>Contact : <a href="mailto:<?php echo e(site('email')); ?>"><?php echo e(site('email')); ?></a><?php if(site('phone')): ?> · <?php echo e(site('phone')); ?><?php endif; ?></p>

<h2>2. Hébergement</h2>
<p>Le site est hébergé par <?php echo e(site('hosting')); ?>.</p>

<h2>3. Propriété intellectuelle</h2>
<p>L'ensemble des contenus du site (textes, images, logos, graphismes, structure) est la propriété de <?php echo e($company); ?> ou de ses partenaires et est protégé par le droit de la propriété intellectuelle. Toute reproduction ou réutilisation, totale ou partielle, sans autorisation écrite préalable est interdite.</p>

<h2>4. Données personnelles</h2>
<p>Les données collectées (nom, e-mail, téléphone, adresse de livraison) servent uniquement à traiter vos commandes, assurer la livraison, le suivi et le service client, et respecter nos obligations légales. Elles ne sont jamais vendues et ne sont communiquées qu'aux prestataires nécessaires à l'exécution de la commande (transporteur, prestataire de paiement).</p>
<p>Elles sont conservées le temps nécessaire à ces finalités et aux obligations légales (comptables notamment). Conformément au RGPD, vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation, d'opposition et de portabilité. Pour l'exercer, écrivez à <a href="mailto:<?php echo e(site('email')); ?>"><?php echo e(site('email')); ?></a>. Vous pouvez également saisir la CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener noreferrer">cnil.fr</a>).</p>

<h2>5. Cookies</h2>
<p>Le site utilise uniquement des cookies techniques indispensables à son fonctionnement (session, panier, langue et devise choisies, sécurité des formulaires). Ils ne servent pas à vous suivre à des fins publicitaires.</p>

<h2>6. Responsabilité</h2>
<p><?php echo e($company); ?> s'efforce d'assurer l'exactitude des informations publiées mais ne peut garantir l'absence d'erreur ou d'interruption du site. Les photographies des produits sont non contractuelles. Les liens vers des sites tiers n'engagent pas la responsabilité de <?php echo e($company); ?>.</p>

<h2>7. Droit applicable</h2>
<p>Les présentes mentions sont soumises au droit français. Les conditions de vente figurent dans nos <a href="<?php echo e(route('terms')); ?>">conditions générales</a>.</p>
<?php /**PATH C:\Users\Yotokod\Documents\bois\resources\views/legal/notice-fr.blade.php ENDPATH**/ ?>