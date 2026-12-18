<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Currency;
use App\Models\Language;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['code' => 'fr', 'name' => 'Français', 'native_name' => 'Français', 'is_default' => true, 'sort_order' => 1],
            ['code' => 'en', 'name' => 'Anglais', 'native_name' => 'English', 'is_default' => false, 'sort_order' => 2],
        ];
        foreach ($languages as $l) {
            Language::updateOrCreate(['code' => $l['code']], $l + ['is_active' => true]);
        }

        $currencies = [
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'rate' => 1, 'is_default' => true, 'sort_order' => 1],
            ['code' => 'USD', 'name' => 'Dollar américain', 'symbol' => '$', 'rate' => 1.08, 'is_default' => false, 'sort_order' => 2],
            ['code' => 'GBP', 'name' => 'Livre sterling', 'symbol' => '£', 'rate' => 0.85, 'is_default' => false, 'sort_order' => 3],
            ['code' => 'CHF', 'name' => 'Franc suisse', 'symbol' => 'CHF', 'rate' => 0.95, 'is_default' => false, 'sort_order' => 4],
        ];
        foreach ($currencies as $c) {
            Currency::updateOrCreate(['code' => $c['code']], $c + ['decimals' => 2, 'is_active' => true]);
        }

        $methods = [
            [
                'code' => 'cash_on_delivery',
                'name' => 'Paiement à la livraison',
                'description' => 'Réglez en espèces ou par chèque à la réception de votre commande.',
                'instructions' => "Merci de prévoir l'appoint à la livraison. Notre livreur vous remettra un reçu.",
                'driver' => 'offline',
                'fee' => 0,
                'sort_order' => 1,
                'translations' => ['en' => [
                    'name' => 'Cash on delivery',
                    'description' => 'Pay by cash or cheque when your order is delivered.',
                    'instructions' => 'Please have the exact amount ready. Our driver will hand you a receipt.',
                ]],
            ],
            [
                'code' => 'bank_transfer',
                'name' => 'Virement bancaire',
                'description' => "Payez par virement, votre commande est préparée dès réception des fonds.",
                'instructions' => "IBAN : FR76 0000 0000 0000 0000 0000 000 — BIC : XXXXFRPP\nMerci d'indiquer le numéro de commande en référence du virement.",
                'driver' => 'offline',
                'fee' => 0,
                'sort_order' => 2,
                'translations' => ['en' => [
                    'name' => 'Bank transfer',
                    'description' => 'Pay by bank transfer, your order is prepared as soon as funds are received.',
                    'instructions' => "IBAN: FR76 0000 0000 0000 0000 0000 000 — BIC: XXXXFRPP\nPlease quote your order number as the transfer reference.",
                ]],
            ],
            [
                'code' => 'card',
                'name' => 'Carte bancaire (démo)',
                'description' => 'Paiement par carte simulé — aucun débit réel.',
                'instructions' => null,
                'driver' => 'card_demo',
                'fee' => 0,
                'sort_order' => 3,
                'translations' => ['en' => [
                    'name' => 'Credit card (demo)',
                    'description' => 'Simulated card payment — no real charge.',
                ]],
            ],
            [
                'code' => 'fedapay',
                'name' => 'Carte bancaire / Mobile Money',
                'description' => 'Paiement sécurisé en ligne par FedaPay (Visa, Mastercard, Mobile Money).',
                'instructions' => null,
                'driver' => 'fedapay',
                'fee' => 0,
                'sort_order' => 4,
                'translations' => ['en' => [
                    'name' => 'Card / Mobile Money',
                    'description' => 'Secure online payment by FedaPay (Visa, Mastercard, Mobile Money).',
                ]],
            ],
            [
                'code' => 'stripe',
                'name' => 'Carte bancaire (Stripe)',
                'description' => 'Paiement sécurisé par carte via Stripe.',
                'instructions' => null,
                'driver' => 'stripe',
                'fee' => 0,
                'sort_order' => 5,
                'translations' => ['en' => [
                    'name' => 'Credit card (Stripe)',
                    'description' => 'Secure card payment powered by Stripe.',
                ]],
            ],
            [
                'code' => 'paypal',
                'name' => 'PayPal',
                'description' => 'Payez avec votre compte PayPal ou par carte via PayPal.',
                'instructions' => null,
                'driver' => 'paypal',
                'fee' => 0,
                'sort_order' => 6,
                'translations' => ['en' => [
                    'name' => 'PayPal',
                    'description' => 'Pay with your PayPal account or card through PayPal.',
                ]],
            ],
        ];
        // Par défaut seul le virement bancaire est actif ; les autres s'activent depuis l'admin.
        // Un réglage is_active déjà modifié en admin est conservé lors d'un re-seed.
        foreach ($methods as $m) {
            $existing = PaymentMethod::where('code', $m['code'])->first();
            PaymentMethod::updateOrCreate(
                ['code' => $m['code']],
                $m + ['is_active' => $existing ? $existing->is_active : $m['code'] === 'bank_transfer']
            );
        }

        $categoryEn = [
            'bois-de-chauffage' => ['name' => 'Firewood', 'description' => 'Oak, beech and mixed hardwood logs, dry and ready to burn'],
            'bois-compresse' => ['name' => 'Compressed wood', 'description' => 'Compressed logs and briquettes, long-lasting burn'],
            'pellets-granules' => ['name' => 'Pellets', 'description' => 'DIN Plus certified wood pellets for stoves and boilers'],
            'poeles-appareils' => ['name' => 'Stoves & heaters', 'description' => 'Wood stoves, pellet stoves and fireplace inserts'],
            'accessoires' => ['name' => 'Accessories', 'description' => 'Firelighters, log holders and fireplace accessories'],
        ];
        foreach ($categoryEn as $slug => $en) {
            Category::where('slug', $slug)->get()->each(fn ($c) => $c->update(['translations' => ['en' => $en]]));
        }

        $productEn = [
            'CB-0001' => ['Oak logs pallet 33cm', 'High-performance dry wood, ready to use. Ideal for stoves and fireplaces. Moisture below 20%.'],
            'CB-0002' => ['Oak logs pallet 50cm', 'Large size for inserts and big open fireplaces. Slow burn.'],
            'CB-0003' => ['Beech logs pallet 33cm', 'Premium beech wood with bright flames and very little ash.'],
            'CB-0004' => ['Mixed wood half-pallet 50cm', 'A blend of hardwoods (oak, beech) for lovely flames and a long burn.'],
            'CB-0005' => ['Hornbeam logs (pack)', 'Calibrated split hornbeam, extra long burn with glowing embers.'],
            'CB-0006' => ['Long-burn compressed logs', 'Pallet of densified logs with no additives, low ash, extended burn time.'],
            'CB-0007' => ['Compressed wood briquettes — 10kg box', 'Densified briquettes, steady burn, compact to store.'],
            'CB-0008' => ['Premium pellets bag 15kg', 'Single bag, DIN Plus certified, 100% softwood. Ideal to try our quality.'],
            'CB-0009' => ['Premium pellets pallet 15kg (66 bags)', 'Shrink-wrapped pallet of 66 bags of 15kg. High calorific value, direct delivery.'],
            'CB-0010' => ['Bulk pellets', 'Delivered in bulk by blower truck, priced per tonne, for silos and tanks.'],
            'CB-0011' => ['Premium pellets 500kg', '500kg big bag of premium hardwood pellets, low ash content.'],
            'CB-0012' => ['Pellets big bag', '1 tonne big bag delivered to your door, ideal for quickly filling a silo.'],
            'CB-0013' => ['Traditional cast iron stove', 'Rustic cast iron stove with panoramic glass, heats up to 90 m².'],
            'CB-0014' => ['Design pellet stove', 'Programmable, 90% efficiency, remote control, contemporary design.'],
            'CB-0015' => ['Compact wood stove', 'High-efficiency log stove, compact size, ideal for small and medium rooms.'],
            'CB-0016' => ['Pellet insert', 'Pellet insert to upgrade an existing fireplace, electronic control.'],
            'CB-0017' => ['Connected pellet stove', 'Mobile app control, weekly scheduling, large-capacity hopper.'],
            'CB-0018' => ['Eco firelighters', 'Braided wood wool and natural wax. Odourless and very effective, box of 50.'],
            'CB-0019' => ['Kindling net', 'Small dry sticks for a quick, eco-friendly fire start, 40L net.'],
            'CB-0020' => ['Indoor log holder', 'Black steel, modern design, 0.5 stere capacity for tidy storage in the living room.'],
        ];
        foreach ($productEn as $sku => [$name, $desc]) {
            Product::withTrashed()->where('sku', $sku)->get()->each(fn ($p) => $p->update(['translations' => ['en' => ['name' => $name, 'description' => $desc]]]));
        }
    }
}
