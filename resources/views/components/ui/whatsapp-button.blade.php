{{--
    Botón «Hablar por WhatsApp». Abre el formulario emergente (<x-site.whatsapp-modal>)
    para registrar a la persona como prospecto antes de pasarla a WhatsApp.
    Sin JavaScript, el enlace lleva directo a WhatsApp.
    :equipment → equipo que queda elegido en el formulario (ej. "Zoomlion ZE215G")
--}}
@props([
    'label' => 'Hablar por WhatsApp',
    'message' => config('losos.contact.whatsapp_message'),
    'equipment' => null,
])

@php($href = 'https://wa.me/'.config('losos.contact.whatsapp').'?text='.rawurlencode($message))

<x-ui.button
    :href="$href"
    target="_blank"
    rel="noopener"
    data-whatsapp-lead
    :data-equipment="$equipment"
    aria-haspopup="dialog"
    {{ $attributes }}>
    <i class="bi bi-whatsapp d-xl-none" aria-hidden="true"></i>
    {{ $label }}
</x-ui.button>
