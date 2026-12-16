<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Pasa el catálogo de database/seeders/data/catalog.php a la base de datos
 * del sitio publicado.
 *
 *   php artisan losos:catalogo                 → crea lo que falta (no pisa lo editado en /admin)
 *   php artisan losos:catalogo --simular       → muestra qué haría, sin guardar nada
 *   php artisan losos:catalogo --ocultar-otros → además oculta (no borra) los productos que no están en la lista
 *   php artisan losos:catalogo --forzar        → vuelve a escribir nombre, marca, tipo y datos de la tarjeta
 *
 * También pone las marcas aliadas con sus logos (public/images/brands).
 *
 * Nunca borra productos ni marcas, ni toca fotos, descripción, ventajas, ficha técnica ni PDF.
 */
class SyncCatalog extends Command
{
    protected $signature = 'losos:catalogo
        {--simular : Mostrar los cambios sin guardarlos}
        {--ocultar-otros : Ocultar los productos publicados que no están en la lista}
        {--forzar : Sobrescribir nombre, marca, categoría, tipo y datos de productos que ya existen}';

    protected $description = 'Sincroniza categorías, tipos y productos con database/seeders/data/catalog.php';

    public function handle(): int
    {
        $data = require database_path('seeders/data/catalog.php');

        DB::beginTransaction();

        try {
            $this->syncCategories($data['categories']);
            $this->syncProducts($data['products']);
            $this->removeUnusedTypes($data['categories']);
            $this->syncBrands($data['brands'] ?? []);
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if ($this->option('simular')) {
            DB::rollBack();
            $this->warn('Simulación: no se guardó nada.');
        } else {
            DB::commit();
            $this->info('Catálogo actualizado.');
        }

        return self::SUCCESS;
    }

    protected function syncCategories(array $categories): void
    {
        $order = 0;

        foreach ($categories as $slug => $item) {
            $category = Category::firstOrNew(['slug' => $slug]);

            if (! $category->exists) {
                $category->fill([
                    'name' => $item['name'],
                    'label' => $item['label'] ?? null,
                    'card_title' => $item['card_title'] ?? null,
                    'excerpt' => $item['excerpt'] ?? null,
                    'description' => $item['description'] ?? null,
                    'benefits' => $item['benefits'] ?? [],
                    'sort_order' => $order,
                ]);
                $this->line("+ Categoría nueva: {$item['name']}");
            }

            // El resumen enumera los tipos, así que se mantiene al día.
            $category->summary = $item['summary'] ?? $category->summary;
            $category->save();
            $order++;

            $typeOrder = 0;

            foreach ($item['types'] ?? [] as $typeSlug => $typeName) {
                $type = $category->types()->firstOrNew(['slug' => $typeSlug]);

                if (! $type->exists) {
                    $this->line("+ Tipo nuevo: {$item['name']} › {$typeName}");
                }

                $type->fill(['name' => $typeName, 'sort_order' => $typeOrder++])->save();
            }
        }
    }

    protected function syncProducts(array $products): void
    {
        $slugs = [];
        $created = $updated = 0;

        foreach ($products as $order => $item) {
            $slugs[] = $item['slug'];

            $category = Category::where('slug', $item['category'])->firstOrFail();
            $type = $category->types()->where('slug', $item['type'])->first();

            $base = [
                'category_id' => $category->id,
                'product_type_id' => $type?->id,
                'name' => $item['name'],
                'brand' => $item['brand'] ?? null,
                'card_specs' => $this->pairs($item['specs'] ?? []),
                'highlights' => $this->pairs($item['highlights'] ?? []),
                'sort_order' => $order,
            ];

            $product = Product::where('slug', $item['slug'])->first();

            if (! $product) {
                Product::create($base + [
                    'slug' => $item['slug'],
                    'tagline' => $item['tagline'] ?? null,
                    'features' => [],
                    'spec_groups' => [],
                    'is_published' => true,
                ]);
                $created++;
                $this->line("+ {$item['brand']} {$item['name']}");

                continue;
            }

            if ($this->option('forzar')) {
                $product->fill($base);
            } else {
                // Solo llena lo que esté vacío: respeta lo que se editó en /admin.
                foreach ($base as $field => $value) {
                    if (blank($product->{$field})) {
                        $product->{$field} = $value;
                    }
                }
            }

            if (blank($product->tagline) && filled($item['tagline'] ?? null)) {
                $product->tagline = $item['tagline'];
            }

            if ($product->isDirty()) {
                $product->save();
                $updated++;
                $this->line("~ {$item['brand']} {$item['name']}");
            }
        }

        $others = Product::published()->whereNotIn('slug', $slugs)->orderBy('id')->get();

        foreach ($others as $product) {
            if ($this->option('ocultar-otros')) {
                $product->update(['is_published' => false]);
                $this->line("- Oculto: {$product->name} ({$product->slug})");
            } else {
                $this->warn("! No está en la lista y sigue publicado: {$product->name} ({$product->slug})");
            }
        }

        $this->info("Productos nuevos: {$created} · actualizados: {$updated} · fuera de la lista: {$others->count()}");
    }

    /**
     * Marcas aliadas: crea las que faltan y pone el logo del repo a las que no
     * tienen uno (un logo subido en /admin no se toca, salvo con --forzar).
     */
    protected function syncBrands(array $brands): void
    {
        $names = [];

        foreach ($brands as $order => $item) {
            $names[] = $item['name'];
            $logo = $item['logo'] ?? null;
            $logo = $logo && file_exists(public_path($logo)) ? $logo : null;

            $brand = Brand::whereRaw('LOWER(name) = ?', [mb_strtolower($item['name'])])->first();

            if (! $brand) {
                Brand::create(['name' => $item['name'], 'logo' => $logo, 'is_active' => true, 'sort_order' => $order]);
                $this->line("+ Marca nueva: {$item['name']}");

                continue;
            }

            $brand->sort_order = $order;

            if ($logo && (blank($brand->logo) || ! file_exists(public_path($brand->logo)) || $this->option('forzar'))) {
                $brand->logo = $logo;
            }

            if ($brand->isDirty()) {
                $brand->save();
                $this->line("~ Marca: {$item['name']}");
            }
        }

        $lower = array_map('mb_strtolower', $names);

        foreach (Brand::where('is_active', true)->get() as $brand) {
            if (in_array(mb_strtolower($brand->name), $lower, true)) {
                continue;
            }

            if ($this->option('ocultar-otros')) {
                $brand->update(['is_active' => false]);
                $this->line("- Marca oculta: {$brand->name}");
            } else {
                $this->warn("! Marca fuera de la lista y activa: {$brand->name}");
            }
        }
    }

    /**
     * Borra los tipos que ya no están en la lista, solo si ningún producto los usa.
     */
    protected function removeUnusedTypes(array $categories): void
    {
        foreach ($categories as $slug => $item) {
            $category = Category::where('slug', $slug)->first();

            $leftovers = ProductType::where('category_id', $category->id)
                ->whereNotIn('slug', array_keys($item['types'] ?? []))
                ->withCount('products')
                ->get();

            foreach ($leftovers as $type) {
                if ($type->products_count === 0) {
                    $type->delete();
                    $this->line("- Tipo eliminado (sin productos): {$item['name']} › {$type->name}");
                } else {
                    $this->warn("! El tipo «{$type->name}» ya no está en la lista pero tiene {$type->products_count} producto(s); se dejó.");
                }
            }
        }
    }

    /**
     * ['Peso' => '21 t'] → [['label' => 'Peso', 'value' => '21 t']]
     */
    protected function pairs(array $map): array
    {
        return collect($map)
            ->map(fn ($value, $label) => ['label' => (string) $label, 'value' => (string) $value])
            ->values()
            ->all();
    }
}
