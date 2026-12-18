@php
    $company = site('company_name') ?: config('app.name');
    $days = (int) (site('withdrawal_days') ?: 14);
    $shipping = money_base(\App\Http\Controllers\CheckoutController::SHIPPING_COST);
    $threshold = money_base(\App\Http\Controllers\CheckoutController::FREE_SHIPPING_THRESHOLD);
@endphp
<h2>1. Purpose and scope</h2>
<p>These general terms and conditions of sale govern sales of products (firewood, pellets, briquettes, firelighters, accessories and heating appliances) made on {{ parse_url(config('app.url'), PHP_URL_HOST) }} between {{ $company }} (“the Seller”) and anyone placing an order (“the Customer”). Placing an order means accepting these terms without reservation.</p>

<h2>2. Products and prices</h2>
<p>The main characteristics of each product are shown on its page. Prices are in euros, including all taxes, excluding delivery costs. They may be displayed in another currency for information only; the amount charged is the one confirmed when ordering. The Seller may change prices at any time; products are invoiced at the price in force when the order is validated. Offers are valid while stocks last.</p>

<h2>3. Ordering</h2>
<p>An order is validated once the order form is completed and a payment method chosen. A summary email is sent to the address provided. The Seller may refuse or cancel an order in case of insufficient stock, an unusable delivery address, an abnormal request or a previous dispute; the Customer is then informed and, where applicable, fully refunded. Order tracking is available at any time from the “Order tracking” page.</p>

<h2>4. Payment</h2>
<p>Payment is made using the methods offered at checkout. When no online payment is offered, the order is recorded and then confirmed by our team, who contact the Customer by email or phone to agree on payment; the order is only shipped once payment is confirmed. Online payments are handled by secure providers: the Seller does not keep full card details.</p>

<h2>5. Delivery</h2>
<ul>
    <li><strong>Areas served:</strong> France and Europe. Products are delivered to the address given by the Customer when ordering.</li>
    <li><strong>Lead time:</strong> {{ site('delivery_delay') }} from confirmation of the order (and payment), unless stated otherwise on the product page. This lead time is indicative; if delivery is more than 30 days late, the Customer may cancel the order and be refunded.</li>
    <li><strong>Delivery costs:</strong> {{ $shipping }} per order, free from {{ $threshold }} of purchases. Additional costs may apply to bulky products or certain destinations; they are shown before validation.</li>
    <li><strong>Receipt:</strong> the Customer or a designated person must be present at the address given. Bulky products (pallets, stoves) need suitable access for the delivery truck; the Customer must report any access constraint when ordering.</li>
    <li><strong>Transfer of risk:</strong> the risk of loss or damage passes to the Customer upon physical handover of the products.</li>
    <li><strong>Checking on delivery:</strong> the Customer checks the parcels in the presence of the driver. In case of missing, damaged or non-compliant goods, they must note precise reservations on the delivery note and inform the Seller by email within 3 working days at <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>, with photos.</li>
</ul>

<h2>6. Right of withdrawal</h2>
<p>Under consumer law, a consumer Customer has <strong>{{ $days }} days</strong> from receipt of the products to withdraw from the contract without giving any reason. To do so, they must inform the Seller of their decision in an unambiguous statement by email to <a href="mailto:{{ site('email') }}">{{ site('email') }}</a> or by post to {{ site('company_address') }}, quoting their order number.</p>
<p>The Customer returns the products no later than {{ $days }} days after communicating their decision, in their original packaging, unused and in perfect resaleable condition. Return costs are borne by the Customer. Bulky or palletised products that cannot be returned by parcel are collected under arrangements agreed with our customer service.</p>
<p>The following cannot be returned: unsealed or opened products that cannot be returned for hygiene or safety reasons (opened pellets, opened firelighters, wood that has been stored or used), customised products made to the Customer's specifications, and products whose condition results from misuse.</p>

<h2>7. Refunds</h2>
<ul>
    <li>In case of withdrawal, the Seller refunds all sums paid (product price and standard delivery costs) <strong>within {{ $days }} days at the latest</strong> of being informed of the Customer's decision. The refund may be withheld until the products are received or until proof of their dispatch is provided.</li>
    <li>The refund is made using the <strong>same payment method</strong> as the order, unless the Customer agrees otherwise, at no cost to them.</li>
    <li>Only standard delivery costs are refunded; extra costs arising from a more expensive delivery method than the default one remain payable by the Customer.</li>
    <li>A returned product that is damaged, or has lost value through handling beyond what is needed to establish its nature and working order, may result in a reduced refund.</li>
    <li>If the Seller cancels an order (out of stock, delivery more than 30 days late, inability to deliver), the Customer is refunded in full within 14 days.</li>
    <li>For a non-compliant or defective product, the Customer may obtain, as appropriate, replacement, repair or refund, with return costs paid by the Seller.</li>
</ul>

<h2>8. Legal guarantees</h2>
<p>The Seller is bound by the legal guarantee of conformity and the guarantee against hidden defects. The Customer may rely on them by contacting customer service. For goods, a consumer has 2 years from delivery to act under the legal guarantee of conformity, without having to prove that the defect existed during that period.</p>

<h2>9. Liability</h2>
<p>The Seller is not liable for use of the products outside their normal use. In particular, the Customer must use wood and pellets in suitable, compliant, swept and maintained appliances. The Seller cannot be held liable in case of force majeure or an unforeseeable and unavoidable act of a third party.</p>

<h2>10. Personal data</h2>
<p>How the Customer's personal data is processed is described in our <a href="{{ route('legal') }}">legal notice</a>.</p>

<h2>11. Customer service</h2>
<p>For any question or complaint: <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>@if(site('phone')) · {{ site('phone') }}@endif · {{ site('company_address') }}.</p>

<h2>12. Mediation and governing law</h2>
@if($mediator = site('mediator'))
    <p>If a dispute is not resolved by our customer service, a consumer Customer may use the following consumer mediator free of charge:</p>
    <p>{!! nl2br(e($mediator)) !!}</p>
@else
    <p>If a dispute is not resolved by our customer service, a consumer Customer may use a consumer mediator free of charge. They may also use the European online dispute resolution platform: <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener noreferrer">ec.europa.eu/consumers/odr</a>.</p>
@endif
<p>These terms are governed by French law. Failing an amicable settlement, French courts have jurisdiction, subject to mandatory rules protecting consumers.</p>
