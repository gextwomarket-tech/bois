@php
    $identity = array_filter([
        __('Raison sociale') => site('company_name'),
        __('Forme juridique') => site('legal_form'),
        'SIRET' => site('siret'),
        __('N° de TVA') => site('vat_number'),
        __('Adresse du siège') => site('company_address'),
        __('E-mail') => site('email'),
        __('Téléphone') => site('phone'),
    ]);
@endphp
@if($identity)
    <dl class="card p-6 legal-id">
        @foreach($identity as $label => $value)
            <dt>{{ $label }}</dt>
            <dd>{{ $value }}</dd>
        @endforeach
    </dl>
@endif
