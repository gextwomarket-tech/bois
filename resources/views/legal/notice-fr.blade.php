@php
    $company = site('company_name') ?: config('app.name');
@endphp
<h2>1. Éditeur du site</h2>
<p>Le site <strong>{{ parse_url(config('app.url'), PHP_URL_HOST) }}</strong> est édité par <strong>{{ $company }}</strong>@if(site('legal_form')), {{ site('legal_form') }}@endif, dont le siège est situé {{ site('company_address') }}@if(site('siret')) (SIRET {{ site('siret') }})@endif @if(site('vat_number')), n° de TVA {{ site('vat_number') }}@endif.</p>
<p>Contact : <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>@if(site('phone')) · {{ site('phone') }}@endif</p>

<h2>2. Hébergement</h2>
<p>Le site est hébergé par {{ site('hosting') }}.</p>

<h2>3. Propriété intellectuelle</h2>
<p>L'ensemble des contenus du site (textes, images, logos, graphismes, structure) est la propriété de {{ $company }} ou de ses partenaires et est protégé par le droit de la propriété intellectuelle. Toute reproduction ou réutilisation, totale ou partielle, sans autorisation écrite préalable est interdite.</p>

<h2>4. Données personnelles</h2>
<p>Les données collectées (nom, e-mail, téléphone, adresse de livraison) servent uniquement à traiter vos commandes, assurer la livraison, le suivi et le service client, et respecter nos obligations légales. Elles ne sont jamais vendues et ne sont communiquées qu'aux prestataires nécessaires à l'exécution de la commande (transporteur, prestataire de paiement).</p>
<p>Elles sont conservées le temps nécessaire à ces finalités et aux obligations légales (comptables notamment). Conformément au RGPD, vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation, d'opposition et de portabilité. Pour l'exercer, écrivez à <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>. Vous pouvez également saisir la CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener noreferrer">cnil.fr</a>).</p>

<h2>5. Cookies</h2>
<p>Le site utilise uniquement des cookies techniques indispensables à son fonctionnement (session, panier, langue et devise choisies, sécurité des formulaires). Ils ne servent pas à vous suivre à des fins publicitaires.</p>

<h2>6. Responsabilité</h2>
<p>{{ $company }} s'efforce d'assurer l'exactitude des informations publiées mais ne peut garantir l'absence d'erreur ou d'interruption du site. Les photographies des produits sont non contractuelles. Les liens vers des sites tiers n'engagent pas la responsabilité de {{ $company }}.</p>

<h2>7. Droit applicable</h2>
<p>Les présentes mentions sont soumises au droit français. Les conditions de vente figurent dans nos <a href="{{ route('terms') }}">conditions générales</a>.</p>
