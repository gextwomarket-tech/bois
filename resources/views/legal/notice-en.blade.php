@php
    $company = site('company_name') ?: config('app.name');
@endphp
<h2>1. Publisher</h2>
<p>The website <strong>{{ parse_url(config('app.url'), PHP_URL_HOST) }}</strong> is published by <strong>{{ $company }}</strong>@if(site('legal_form')), {{ site('legal_form') }}@endif, registered office: {{ site('company_address') }}@if(site('siret')) (SIRET {{ site('siret') }})@endif @if(site('vat_number')), VAT no. {{ site('vat_number') }}@endif.</p>
<p>Contact: <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>@if(site('phone')) · {{ site('phone') }}@endif</p>

<h2>2. Hosting</h2>
<p>The website is hosted by {{ site('hosting') }}.</p>

<h2>3. Intellectual property</h2>
<p>All content on this website (texts, images, logos, graphics, structure) belongs to {{ $company }} or its partners and is protected by intellectual property law. Any reproduction or reuse, in whole or in part, without prior written permission is prohibited.</p>

<h2>4. Personal data</h2>
<p>The data we collect (name, email, phone number, delivery address) is used solely to process your orders, deliver them, provide order tracking and customer service, and meet our legal obligations. It is never sold and is only shared with providers needed to fulfil your order (carrier, payment provider).</p>
<p>Under the GDPR you have the right to access, rectify, erase, restrict, object to and port your data. To exercise these rights, write to <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>. You may also lodge a complaint with the CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener noreferrer">cnil.fr</a>).</p>

<h2>5. Cookies</h2>
<p>This website only uses technical cookies that are essential to its operation (session, cart, chosen language and currency, form security). They are not used to track you for advertising.</p>

<h2>6. Liability</h2>
<p>{{ $company }} strives to keep the published information accurate but cannot guarantee that the site is error-free or uninterrupted. Product photographs are non-contractual. {{ $company }} is not liable for third-party websites linked from this site.</p>

<h2>7. Governing law</h2>
<p>These notices are governed by French law. Our terms of sale are set out in our <a href="{{ route('terms') }}">terms and conditions</a>.</p>
