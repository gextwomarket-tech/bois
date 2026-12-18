<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\ProductImage;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate : un re-seed ne réinitialise jamais un mot de passe déjà changé.
        User::firstOrCreate(
            ['email' => 'admin@chauffageberger.fr'],
            [
                'name' => 'Administrateur',
                'password' => 'Admin123!',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        if (! app()->isProduction()) {
            User::firstOrCreate(
                ['email' => 'client@chauffageberger.fr'],
                [
                    'name' => 'Client Démo',
                    'password' => 'Client123!',
                    'role' => 'customer',
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->importCatalog();

        $this->call(CatalogEnrichmentSeeder::class);

        $this->call(SettingsSeeder::class);
    }

    /** Galeries importées (galleries.json) : ne touche pas aux photos ajoutées à la main depuis l'admin. */
    private function syncGalleries(): void
    {
        $file = database_path('seeders/data/galleries.json');
        if (! is_file($file)) {
            return;
        }

        // Les photos importées sont entièrement régénérées depuis galleries.json.
        DB::table('product_images')->where('path', 'like', 'products/gallery/%')->delete();

        foreach (json_decode(file_get_contents($file), true) as $sku => $paths) {
            $product = Product::where('sku', $sku)->first();
            if (! $product) {
                continue;
            }
            foreach (array_values($paths) as $i => $path) {
                $product->images()->create(['path' => $path, 'sort_order' => $i]);
            }
        }
    }

    private function importCatalog(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/catalog.json')), true);

        // Dès qu'il existe des commandes, on met à jour sans rien supprimer (identifiants et stocks conservés).
        $upsert = Order::query()->exists();

        if (! $upsert) {
            Schema::disableForeignKeyConstraints();
            StockMovement::truncate();
            Product::withTrashed()->forceDelete();
            Category::query()->delete();
            Schema::enableForeignKeyConstraints();
        }

        $categories = [];
        foreach ($data['categories'] as $c) {
            $categories[$c['slug']] = Category::updateOrCreate(['slug' => $c['slug']], [
                'name' => $c['name'],
                'description' => $c['description'] ?: null,
                'translations' => ['en' => ['name' => $c['name_en']]],
            ]);
        }

        // Catalogues additionnels (ex. annonces de labonnestere.fr) : mêmes champs, mêmes catégories.
        foreach (glob(database_path('seeders/data/catalog_*.json')) as $extra) {
            $more = json_decode(file_get_contents($extra), true);
            $data['products'] = array_merge($data['products'], $more['products'] ?? []);
        }

        $categoryImages = [];
        foreach ($data['products'] as $p) {
            // Les produits « + offert/gratuit » portent des bannières promo : on les évite pour l'image de catégorie.
            if ($p['image'] && ! $p['featured'] && ! preg_match('/\+|offert|gratuit/iu', $p['name'])) {
                // Les visuels éditoriaux du catalogue principal (CB-) priment sur les photos d'annonces (LBS-).
                $categoryImages[$p['category']][str_starts_with($p['sku'], 'LBS-') ? 'lbs' : 'main'][] = $p['image'];
            }
            $attributes = [
                'name' => $p['name'],
                'slug' => Str::slug($p['name']).'-'.substr($p['slug'], -6),
                'description' => $p['description'] ?: $p['name'],
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
                'category_id' => $categories[$p['category']]->id,
                'image' => $p['image'],
                'low_stock_threshold' => 5,
                'status' => 'active',
                'is_featured' => $p['featured'],
            ];
            $existing = $upsert ? Product::withTrashed()->where('sku', $p['sku'])->first() : null;
            if ($existing) {
                $existing->restore();
                $existing->update($attributes);
            } else {
                Product::create($attributes + ['sku' => $p['sku'], 'stock_quantity' => $p['stock']]);
            }
        }

        $this->syncGalleries();

        // Image de catégorie : photo d'un produit au milieu de la liste, pour ne pas dupliquer
        // les produits mis en avant ou récents affichés sur l'accueil.
        foreach ($categoryImages as $slug => $groups) {
            $images = $groups['main'] ?? $groups['lbs'];
            $categories[$slug]->update(['image' => $images[intdiv(count($images), 3)]]);
        }
    }
}
