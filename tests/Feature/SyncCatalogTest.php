<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_the_catalog_and_hides_old_products(): void
    {
        // Simula el sitio publicado: categoría con el tipo viejo y un producto de ejemplo.
        $category = Category::create(['name' => 'Equipo Industrial', 'slug' => 'equipo-industrial', 'summary' => 'Viejo']);
        $category->types()->create(['name' => 'Plataformas de elevación', 'slug' => 'plataformas-de-elevacion']);
        $muevetierra = Category::create(['name' => 'Maquinaria Muevetierra', 'slug' => 'maquinaria-muevetierra']);
        Product::create(['category_id' => $muevetierra->id, 'name' => 'ZE215E PRO', 'slug' => 'ze215e-pro', 'is_published' => true]);

        $this->artisan('losos:catalogo', ['--ocultar-otros' => true])->assertSuccessful();

        $this->assertSame(36, Product::published()->count());
        $this->assertFalse(Product::where('slug', 'ze215e-pro')->first()->is_published);
        $this->assertDatabaseMissing('product_types', ['slug' => 'plataformas-de-elevacion']);
        $this->assertDatabaseHas('product_types', ['slug' => 'telehandlers']);

        $zs080v = Product::where('slug', 'zs080v')->first();
        $this->assertSame('Zoomlion', $zs080v->brand);
        $this->assertSame('cargadores', $zs080v->type->slug);
        $this->assertSame('2,860 kg', $zs080v->card_specs[0]['value']);

        $this->assertSame(12, \App\Models\Brand::where('is_active', true)->count());
        $this->assertSame('images/brands/lonking.webp', \App\Models\Brand::where('name', 'Lonking')->value('logo'));

        $this->get('/productos/equipo-industrial?tipo=telehandlers')->assertOk()->assertSee('MHT-X 790');
        $this->get('/productos/maquinaria-muevetierra/cdm7130')->assertOk();
    }

    public function test_it_does_not_overwrite_admin_edits(): void
    {
        $this->artisan('losos:catalogo')->assertSuccessful();

        Product::where('slug', 'ze215g')->update(['name' => 'ZE215G editado']);

        $this->artisan('losos:catalogo')->assertSuccessful();
        $this->assertSame('ZE215G editado', Product::where('slug', 'ze215g')->value('name'));

        $this->artisan('losos:catalogo', ['--forzar' => true])->assertSuccessful();
        $this->assertSame('ZE215G', Product::where('slug', 'ze215g')->value('name'));
    }

    public function test_simulation_saves_nothing(): void
    {
        $this->artisan('losos:catalogo', ['--simular' => true])->assertSuccessful();

        $this->assertSame(0, Product::count());
    }
}
