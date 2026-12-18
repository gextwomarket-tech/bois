<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Complète le catalogue par défaut : classement, descriptions homogènes, photos et galeries.
 *
 * Les descriptions sont construites uniquement à partir des faits présents dans le nom ou dans
 * le texte importé (essence, longueur, poids, humidité, certification). Rejouable sans doublon.
 */
class CatalogEnrichmentSeeder extends Seeder
{
    private const MIN_PHOTOS = 3;

    private const ESSENCES = [
        'chene' => ['chêne', 'Bois dense, il brûle lentement et conserve des braises longtemps : idéal pour les soirées et les nuits.'],
        'hetre' => ['hêtre', 'Bois dur apprécié pour sa flamme claire, sa chaleur régulière et ses belles braises.'],
        'charme' => ['charme', 'Parmi les essences européennes les plus lourdes : chaleur intense et combustion longue.'],
        'frene' => ['frêne', 'Polyvalent et facile à allumer, il donne une chaleur stable du début à la fin de la flambée.'],
        'bouleau' => ['bouleau', "S'allume vite et offre de belles flammes vives, parfait pour démarrer le feu."],
        'aulne' => ['aulne', 'Bois tendre qui prend rapidement, adapté aux mi-saisons et aux flambées courtes.'],
        'acacia' => ['acacia', 'Bois très dur à fort pouvoir calorifique, à la combustion lente.'],
        'chataignier' => ['châtaignier', 'Bois chaleureux à réserver de préférence aux foyers fermés, car il peut éclater.'],
    ];

    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');
        $slugs = $categories->flip();

        foreach (Product::withTrashed()->get() as $product) {
            // Les produits saisis dans l'administration ne sont jamais modifiés.
            if (! preg_match('/^(CB|LBS)-/', $product->sku)) {
                continue;
            }

            $categoryId = $this->categoryFor($product->name, $categories) ?? $product->category_id;
            $product->category_id = $categoryId;

            // Le texte importé sert de source de faits tant qu'il n'a pas été réécrit.
            if (! str_contains((string) $product->description, "Caractéristiques\n")) {
                $product->description = $this->describe($product, $slugs[$categoryId] ?? '');
            }
            $product->timestamps = false;
            $product->save();
        }

        $this->completePhotos();
    }

    /** Les lots « + allume-feu offert » étaient rangés dans Allume-feu à l'import. */
    private function categoryFor(string $name, $categories): ?int
    {
        $n = Str::lower(Str::ascii($name));

        if (str_starts_with($n, 'housse de palette')) {
            return $categories['stockage-du-bois'] ?? null;
        }
        if (preg_match('/palette/', $n) && preg_match('/offert|gratuit/', $n)) {
            $slug = match (true) {
                str_contains($n, 'granul') => 'granules-de-bois',
                str_contains($n, 'briquette') => 'briquettes-de-bois',
                default => 'bois-de-chauffage',
            };

            return $categories[$slug] ?? null;
        }

        return null;
    }

    private function describe(Product $product, string $category): string
    {
        $name = $product->name;
        $source = (string) $product->description;
        $plain = Str::lower(Str::ascii($name));
        $all = $plain.' '.Str::lower(Str::ascii($source));

        $essences = array_values(array_filter(array_keys(self::ESSENCES), fn ($e) => preg_match('/\b'.$e.'\b/', $plain)));
        $essenceNames = array_map(fn ($e) => self::ESSENCES[$e][0], $essences);

        preg_match_all('/(\d+)\s*cm\b/i', $name, $m);
        $lengths = array_unique(array_map(fn ($v) => $v.' cm', $m[1]));
        if (preg_match('/\b1\s*m\b/i', $name)) {
            $lengths[] = '1 m';
        }

        $intro = [
            'bois-de-chauffage' => 'Bûches fendues pour poêle, insert ou cheminée.',
            'bois-de-feu-dans-les-filets' => 'Bûches conditionnées en filets : faciles à porter, à ranger et à garder au sec.',
            'briquettes-de-bois' => 'Briquettes de bois compressé, régulières et faciles à empiler.',
            'granules-de-bois' => 'Granulés de bois (pellets) pour poêles et chaudières à granulés.',
            'allume-feu' => 'De quoi démarrer votre feu rapidement et sans effort.',
            'stockage-du-bois' => 'Pour ranger, protéger ou transporter votre bois de chauffage.',
            'charbon-de-bois' => 'Pour vos grillades au barbecue, entre amis comme en famille.',
            'bois-de-fumage' => 'Pour parfumer vos grillades et vos cuissons lentes au barbecue.',
            'cheminee-de-jardin' => 'Un foyer de plein air pour prolonger les soirées dehors.',
        ][$category] ?? 'Article de la sélection Chauffage Berger.';

        $lead = rtrim($name, '. ').'. '.$intro;
        $why = implode(' ', array_map(fn ($e) => ucfirst(self::ESSENCES[$e][0]).' : '.lcfirst(self::ESSENCES[$e][1]), array_slice($essences, 0, 3)));

        $specs = [];
        if ($essenceNames) {
            $specs[] = (count($essenceNames) > 1 ? 'Essences : ' : 'Essence : ').implode(', ', $essenceNames);
        } elseif (str_contains($plain, 'feuillus')) {
            $specs[] = 'Essences : mélange de feuillus durs';
        }
        if ($lengths && in_array($category, ['bois-de-chauffage', 'bois-de-feu-dans-les-filets'])) {
            $specs[] = 'Longueur des bûches : '.implode(' / ', $lengths);
        }
        if (preg_match('/(\d+)\s*sacs?\s*(?:en filet\s*)?x\s*(\d+(?:[.,]\d+)?)\s*(kg|l)\b/i', $name, $x)) {
            $specs[] = "Conditionnement : {$x[1]} sacs de {$x[2]} ".($x[3] === 'kg' || $x[3] === 'KG' ? 'kg' : 'L');
        } elseif (preg_match('/(\d+)\s*sacs? de (\d+)\s*litres/i', $name, $x)) {
            $specs[] = "Conditionnement : {$x[1]} sacs de {$x[2]} L";
        }
        if (preg_match('/\(\s*(\d+(?:[.,]\d+)?)\s*kg\s*\)/i', $name, $x) || preg_match('/(\d+(?:[.,]\d+)?)\s*kg\)? (?:au total|total)/i', $source, $x) || preg_match('/\((\d{3,4}) kg\)/', $source, $x)) {
            $specs[] = "Poids total : {$x[1]} kg";
        }
        if (str_contains($plain, 'le stere')) {
            $specs[] = 'Unité de vente : le stère';
        }
        if (preg_match('/seche au four/', $plain.' '.Str::lower(Str::ascii($source)))) {
            $specs[] = 'Séchage : au four';
        }
        if (preg_match('/(?:humidité|d.humidité)[^.\n%]{0,30}?(\d{1,2})\s*%|(\d{1,2})\s*%\s*(?:d.humidité|maximum)/iu', $source, $x)) {
            $specs[] = 'Humidité indiquée : '.($x[1] ?: $x[2]).' %';
        }
        if (preg_match('/(\d(?:[.,]\d)?)\s*kwh\s*\/\s*kg/i', $source, $x)) {
            $specs[] = 'Pouvoir calorifique : '.str_replace('.', ',', $x[1]).' kWh/kg';
        }
        if (str_contains($all, 'fsc')) {
            $specs[] = 'Certification : FSC';
        }
        if (preg_match('/(?:offerts?|gratuits?)/iu', $name)) {
            $specs[] = "Cadeau inclus dans le lot (voir l'intitulé du produit)";
        }
        $specs[] = 'Référence : '.$product->sku;

        $tips = match ($category) {
            'bois-de-chauffage', 'bois-de-feu-dans-les-filets' => [
                'Stockez le bois sous abri, surélevé du sol et aéré',
                'Rentrez quelques bûches un ou deux jours avant de les brûler',
                'Faites ramoner votre conduit selon la réglementation locale',
            ],
            'briquettes-de-bois' => [
                "Conservez les briquettes à l'abri de l'humidité",
                'Chargez progressivement : elles gonflent et chauffent fort',
                "Réglez l'arrivée d'air pour allonger la combustion",
            ],
            'granules-de-bois' => [
                'Gardez les sacs fermés, au sec et à distance des murs humides',
                'Vérifiez la compatibilité avec la notice de votre appareil',
                'Videz régulièrement le bac à cendres',
            ],
            'allume-feu' => [
                "Placez l'allume-feu sous le petit bois, arrivée d'air ouverte",
                "N'utilisez jamais de liquide inflammable en complément",
                'Conservez hors de portée des enfants',
            ],
            'charbon-de-bois', 'bois-de-fumage' => [
                "Utilisez uniquement en extérieur, jamais dans un local fermé",
                'Attendez que les braises soient couvertes de cendre grise avant de cuire',
                'Conservez le sac au sec',
            ],
            'cheminee-de-jardin' => [
                'Installez sur un sol stable et non inflammable',
                'Gardez une distance de sécurité avec les murs et la végétation',
                'Ne laissez jamais le feu sans surveillance',
            ],
            default => ['Vérifiez les dimensions avant de commander', 'Nettoyez et rangez au sec hors saison'],
        };

        return implode("\n\n", array_filter([
            $lead,
            $why,
            "Caractéristiques\n• ".implode("\n• ", $specs),
            "Conseils d'utilisation\n• ".implode("\n• ", $tips),
        ]));
    }

    /** Photo principale manquante et galeries courtes : photos d'articles proches (même rayon). */
    private function completePhotos(): void
    {
        $products = Product::with('images')->get();

        $key = function (Product $p) {
            $plain = Str::lower(Str::ascii($p->name));
            $words = ['chene', 'hetre', 'charme', 'frene', 'bouleau', 'aulne', 'acacia', 'filet', 'sac', 'palette', 'ruf', 'pini', 'nuit', 'giant', 'copeaux', 'allume', 'bois d\'allumage'];

            return array_values(array_filter($words, fn ($w) => str_contains($plain, $w)));
        };
        $keys = $products->mapWithKeys(fn ($p) => [$p->id => $key($p)]);

        // Photos « catalogue » (CB-, sans bannière promotionnelle) utilisables comme illustration.
        $pool = $products->filter(fn ($p) => $p->image && str_starts_with($p->sku, 'CB-') && ! preg_match('/offert|gratuit|\+/iu', $p->name))
            ->groupBy('category_id');

        foreach ($products as $product) {
            $similar = ($pool[$product->category_id] ?? collect())
                ->where('id', '!=', $product->id)
                ->sortByDesc(fn ($p) => count(array_intersect($keys[$p->id], $keys[$product->id])) * 1000 + (crc32($product->sku.$p->sku) % 997))
                ->values();

            if (! $product->image && $similar->isNotEmpty()) {
                $product->timestamps = false;
                $product->update(['image' => $similar->first()->image]);
            }

            $used = $product->images->pluck('path')->push($product->image)->filter()->unique();
            $order = (int) $product->images->max('sort_order');
            foreach ($similar as $other) {
                if ($used->count() >= self::MIN_PHOTOS) {
                    break;
                }
                if (! $used->contains($other->image)) {
                    $product->images()->create(['path' => $other->image, 'sort_order' => ++$order]);
                    $used->push($other->image);
                }
            }
        }
    }
}
