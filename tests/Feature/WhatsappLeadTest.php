<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsappLeadTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'https://app.losos.mx/prospectos/abc';

    private function form(array $extra = []): array
    {
        return $extra + [
            'name' => 'Juan Pérez', 'phone_code' => '+52', 'phone' => '999 123 4567',
            'company' => 'Constructora del Sureste', 'equipment' => 'Zoomlion ZE215G',
        ];
    }

    public function test_lead_is_saved_sent_to_nerby_and_gets_whatsapp_link(): void
    {
        config(['services.nerby.leads_url' => self::URL, 'losos.contact.whatsapp' => '529992341212']);
        Http::fake([self::URL => Http::response(['ok' => true])]);

        $response = $this->postJson(route('whatsapp.store'), $this->form())->assertOk();

        $this->assertSame(
            'https://wa.me/529992341212?text='.rawurlencode('Hola, soy Juan Pérez de Constructora del Sureste. Me interesa Zoomlion ZE215G.'),
            $response->json('url'),
        );

        $message = ContactMessage::sole();
        $this->assertSame('whatsapp', $message->source);
        $this->assertSame('+52 999 123 4567', $message->phone);
        $this->assertNull($message->email);
        $this->assertNotNull($message->nerby_sent_at);

        Http::assertSent(fn (Request $request) => $request['nombre'] === 'Juan Pérez'
            && $request['telefono'] === '+52 999 123 4567'
            && $request['interes'] === 'Zoomlion ZE215G'
            && str_contains($request['mensaje'], 'WhatsApp'));
    }

    public function test_other_question_option_writes_a_generic_message(): void
    {
        $url = $this->postJson(route('whatsapp.store'), $this->form(['equipment' => 'Tengo otra duda', 'company' => null]))
            ->assertOk()
            ->json('url');

        $this->assertStringEndsWith(rawurlencode('Hola, soy Juan Pérez. Tengo una duda.'), $url);
    }

    public function test_whatsapp_opens_even_if_nerby_is_down(): void
    {
        config(['services.nerby.leads_url' => self::URL]);
        Http::fake([self::URL => Http::response('caído', 500)]);

        $this->postJson(route('whatsapp.store'), $this->form())->assertOk()->assertJsonStructure(['url']);

        $this->assertNull(ContactMessage::sole()->nerby_sent_at);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->postJson(route('whatsapp.store'), ['phone_code' => '+52', 'phone' => '12'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'equipment']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_bots_filling_the_trap_are_not_saved(): void
    {
        $this->postJson(route('whatsapp.store'), $this->form(['sitio_web' => 'http://spam.test']))->assertOk();

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_modal_and_privacy_page_render(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->get('/productos/maquinaria-muevetierra/ze215g')
            ->assertOk()
            ->assertSee('data-whatsapp-modal', false)
            ->assertSee('data-equipment="Zoomlion ZE215G"', false)
            ->assertSee('Tengo otra duda');

        $this->get(route('privacy'))->assertOk()->assertSee('derechos ARCO');
    }
}
