@php
    $name = config('losos.name');
    $email = config('losos.contact.email');
    $office = config('losos.locations.office');
    $updated = '16 de diciembre de 2026';
@endphp

<x-layouts.app
    title="Aviso de privacidad"
    description="Cómo {{ $name }} trata los datos personales que nos compartes en este sitio y cómo ejercer tus derechos de acceso, rectificación, cancelación y oposición."
    :canonical="route('privacy')">

    <x-sections.page-hero>Aviso de privacidad</x-sections.page-hero>

    <x-ui.section class="legal-page">
        <article class="legal-page__body">
            <p class="legal-page__updated">Última actualización: {{ $updated }}</p>

            <h2>1. Quién es responsable de tus datos</h2>
            <p>
                {{ $name }} (en adelante, «Losos»), con domicilio en {{ $office['full'] }}, es responsable del
                tratamiento de los datos personales que nos proporcionas a través de este sitio, conforme a la
                Ley Federal de Protección de Datos Personales en Posesión de los Particulares.
            </p>

            <h2>2. Qué datos recabamos</h2>
            <p>Cuando nos escribes desde el formulario de contacto o el botón «Hablar por WhatsApp», recabamos:</p>
            <ul>
                <li>Nombre y apellido.</li>
                <li>Teléfono y, en su caso, correo electrónico.</li>
                <li>Empresa para la que trabajas (opcional).</li>
                <li>El equipo o servicio que te interesa.</li>
            </ul>
            <p>No recabamos datos personales sensibles.</p>

            <h2>3. Para qué los usamos</h2>
            <p>Usamos tus datos para estas finalidades, que son necesarias para atenderte:</p>
            <ul>
                <li>Responder tu solicitud y darte información sobre maquinaria, refacciones, renta y servicio técnico.</li>
                <li>Contactarte por WhatsApp, teléfono o correo para dar seguimiento a tu solicitud.</li>
                <li>Preparar cotizaciones y, si nos compras, atender la venta y el servicio postventa.</li>
            </ul>
            <p>
                Además, y solo si no te opones, podemos usarlos para enviarte información sobre promociones y
                equipos nuevos. Esta finalidad no es necesaria para atenderte: puedes negarte en cualquier momento
                escribiendo a <a href="mailto:{{ $email }}">{{ $email }}</a>, y eso no afecta tu solicitud.
            </p>

            <h2>4. Con quién los compartimos</h2>
            <p>
                Para atenderte usamos proveedores que tratan tus datos por cuenta nuestra y solo para estos fines:
                la plataforma de gestión de clientes donde registramos tu solicitud, el servicio de hospedaje de
                este sitio y, si eliges hablar por WhatsApp, ese servicio de mensajería. No vendemos ni rentamos
                tus datos personales.
            </p>

            <h2>5. Cómo limitar el uso de tus datos</h2>
            <p>
                Puedes pedir que dejemos de usar tus datos para promociones o limitar su uso escribiendo a
                <a href="mailto:{{ $email }}">{{ $email }}</a> con el asunto «Limitar uso de datos».
            </p>

            <h2>6. Tus derechos ARCO</h2>
            <p>
                Tienes derecho a acceder a tus datos, rectificarlos si son inexactos, cancelarlos u oponerte a su
                tratamiento (derechos ARCO). Para ejercerlos, envía tu solicitud a
                <a href="mailto:{{ $email }}">{{ $email }}</a> con:
            </p>
            <ul>
                <li>Tu nombre y un correo o domicilio para responderte.</li>
                <li>Una identificación oficial o, si actúa alguien en tu nombre, el documento que acredite la representación.</li>
                <li>El derecho que quieres ejercer y una descripción clara de los datos de que se trata.</li>
                <li>Cualquier dato que nos ayude a localizar tu información, como la fecha en que nos escribiste.</li>
            </ul>
            <p>Te responderemos por el mismo medio en los plazos que establece la ley.</p>

            <h2>7. Cambios a este aviso</h2>
            <p>
                Cualquier cambio a este aviso de privacidad se publicará en esta misma página
                (<a href="{{ route('privacy') }}">{{ route('privacy') }}</a>), con su fecha de actualización.
            </p>
        </article>
    </x-ui.section>

</x-layouts.app>
