<?php

namespace App\Http\Controllers;

use App\Http\Requests\WhatsappLeadRequest;
use App\Models\ContactMessage;
use App\Support\NerbyLeads;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Formulario emergente del botón «Hablar por WhatsApp».
 * Guarda a la persona como prospecto (y la manda a Nerby) y regresa el enlace de
 * WhatsApp con un mensaje ya escrito con sus datos. Si Nerby no responde, el
 * prospecto queda pendiente y WhatsApp se abre igual: nunca se frena a quien escribe.
 */
class WhatsappLeadController extends Controller
{
    public function store(WhatsappLeadRequest $request, NerbyLeads $nerby): JsonResponse
    {
        $data = $request->validated();

        // Robot: se le contesta igual, pero no se guarda nada
        if (filled($data['sitio_web'] ?? null)) {
            return response()->json(['url' => $this->whatsappUrl(config('losos.contact.whatsapp_message'))]);
        }

        $name = Str::squish($data['name']);
        $company = filled($data['company'] ?? null) ? Str::squish($data['company']) : null;
        $wantsOther = $data['equipment'] === self::OTHER;

        $message = ContactMessage::create([
            'source' => ContactMessage::SOURCE_WHATSAPP,
            'first_name' => $name,
            'phone' => trim($data['phone_code'].' '.Str::squish($data['phone'])),
            'company' => $company,
            'equipment' => $data['equipment'],
            'page_url' => Str::limit((string) ($data['page_url'] ?? $request->headers->get('referer')), 290, ''),
        ]);

        if (! $nerby->send($message) && $nerby->enabled()) {
            Log::warning('Prospecto de WhatsApp pendiente de llegar a Nerby', ['id' => $message->id, 'error' => $message->nerby_error]);
        }

        $text = 'Hola, soy '.$name.($company ? ' de '.$company : '').'. '
            .($wantsOther ? 'Tengo una duda.' : 'Me interesa '.$data['equipment'].'.');

        return response()->json(['url' => $this->whatsappUrl($text)]);
    }

    /** Opción del formulario para quien no busca un equipo en particular. */
    public const OTHER = 'Tengo otra duda';

    protected function whatsappUrl(string $text): string
    {
        return 'https://wa.me/'.config('losos.contact.whatsapp').'?text='.rawurlencode($text);
    }
}
