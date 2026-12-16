{{--
    Formulario emergente de «Hablar por WhatsApp» (una sola vez por página, en el layout).
    Lo abre cualquier botón con [data-whatsapp-lead]; si el botón trae data-equipment,
    ese equipo queda elegido. Lógica en resources/js/modules/whatsapp-lead.js.
--}}
@php($groups = app(\App\Support\Catalog::class)->whatsappOptions())

<dialog class="wa-modal" id="whatsapp-lead" data-lenis-prevent aria-labelledby="wa-modal-title" data-whatsapp-modal>
    <form class="wa-modal__panel" method="POST" action="{{ route('whatsapp.store') }}" novalidate data-whatsapp-form>
        <button type="button" class="wa-modal__close" aria-label="Cerrar" data-whatsapp-close>
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

        <h2 class="wa-modal__title" id="wa-modal-title">Hablemos por WhatsApp</h2>
        <p class="wa-modal__lead">Déjanos tus datos y te atendemos en WhatsApp al instante.</p>

        <div class="form-field">
            <label for="wa-name" class="form-label">Nombre</label>
            <input type="text" id="wa-name" name="name" class="form-control" placeholder="Cecilia Acevedo" autocomplete="name" maxlength="80" required>
            <div class="invalid-feedback" data-error-for="name"></div>
        </div>

        <div class="form-field phone-field">
            <label for="wa-phone" class="form-label">Teléfono (WhatsApp)</label>
            <div class="input-group has-validation">
                <select name="phone_code" class="form-select phone-field__code" aria-label="Lada">
                    <option value="+52" selected>MX</option>
                    <option value="+1">US</option>
                </select>
                <input type="tel" id="wa-phone" name="phone" class="form-control" placeholder="999 123 4567" autocomplete="tel-national" maxlength="25" required>
                <div class="invalid-feedback" data-error-for="phone"></div>
            </div>
        </div>

        <div class="form-field">
            <label for="wa-company" class="form-label">Empresa <span class="wa-modal__optional">(opcional)</span></label>
            <input type="text" id="wa-company" name="company" class="form-control" placeholder="Nombre de tu empresa" autocomplete="organization" maxlength="150">
            <div class="invalid-feedback" data-error-for="company"></div>
        </div>

        <div class="form-field">
            <label for="wa-equipment" class="form-label">¿Qué equipo te interesa?</label>
            <select id="wa-equipment" name="equipment" class="form-select" required>
                <option value="" selected disabled>Elige una opción</option>
                @foreach ($groups as $category => $options)
                    <optgroup label="{{ $category }}">
                        @foreach ($options as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
                <option value="{{ \App\Http\Controllers\WhatsappLeadController::OTHER }}">{{ \App\Http\Controllers\WhatsappLeadController::OTHER }}</option>
            </select>
            <div class="invalid-feedback" data-error-for="equipment"></div>
        </div>

        {{-- Campo trampa: las personas no lo ven; si viene lleno, lo llenó un robot --}}
        <input type="text" name="sitio_web" class="wa-modal__trap" tabindex="-1" autocomplete="off" aria-hidden="true">

        <p class="wa-modal__error" role="alert" data-whatsapp-error hidden></p>

        <x-ui.button type="submit" class="wa-modal__submit" data-whatsapp-submit>
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
            <span data-label>Continuar en WhatsApp</span>
        </x-ui.button>

        <p class="wa-modal__legal">
            Al continuar aceptas nuestro <a href="{{ route('privacy') }}" target="_blank">aviso de privacidad</a>.
        </p>
    </form>
</dialog>
