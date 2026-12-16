/**
 * «Hablar por WhatsApp»: antes de abrir WhatsApp se piden los datos de la persona
 * en un formulario emergente (<x-site.whatsapp-modal>). El servidor la guarda como
 * prospecto, la manda a Nerby y regresa el enlace de WhatsApp con un mensaje ya
 * escrito. Si algo falla en el servidor, WhatsApp se abre igual con el mensaje genérico.
 */
const isMobile = () => window.matchMedia('(max-width: 991.98px)').matches || /Android|iPhone|iPad/i.test(navigator.userAgent);

export function initWhatsappLead() {
    const modal = document.querySelector('[data-whatsapp-modal]');
    const form = modal?.querySelector('[data-whatsapp-form]');

    if (!modal || !form || typeof modal.showModal !== 'function') {
        return; // sin <dialog>: los botones siguen yendo directo a WhatsApp
    }

    const equipment = form.elements.equipment;
    const submit = form.querySelector('[data-whatsapp-submit]');
    const submitLabel = submit.querySelector('[data-label]');
    const generalError = form.querySelector('[data-whatsapp-error]');
    let fallbackUrl = null;
    let sending = false;

    const clearErrors = () => {
        form.querySelectorAll('.is-invalid').forEach((field) => field.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((box) => { box.textContent = ''; });
        generalError.hidden = true;
    };

    const showError = (name, text) => {
        const field = form.elements[name];
        const box = form.querySelector(`[data-error-for="${name}"]`);
        field?.classList.add('is-invalid');
        if (box) box.textContent = text;
    };

    const setSending = (value) => {
        sending = value;
        submit.disabled = value;
        submitLabel.textContent = value ? 'Abriendo WhatsApp…' : 'Continuar en WhatsApp';
    };

    // Abrir desde cualquier botón de WhatsApp
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-whatsapp-lead]');

        if (!button || event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
            return;
        }

        event.preventDefault();
        fallbackUrl = button.getAttribute('href');
        clearErrors();

        const wanted = button.dataset.equipment;
        if (wanted && [...equipment.options].some((option) => option.value === wanted)) {
            equipment.value = wanted;
        }

        modal.showModal();
        document.documentElement.classList.add('has-modal');
        form.elements.name.focus();
    });

    modal.addEventListener('close', () => document.documentElement.classList.remove('has-modal'));
    modal.querySelector('[data-whatsapp-close]').addEventListener('click', () => modal.close());

    // Clic fuera del panel cierra
    modal.addEventListener('click', (event) => {
        if (event.target === modal) modal.close();
    });

    form.addEventListener('input', (event) => {
        event.target.classList.remove('is-invalid');
        const box = form.querySelector(`[data-error-for="${event.target.name}"]`);
        if (box) box.textContent = '';
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (sending) return;
        clearErrors();

        // Revisión rápida antes de enviar
        let valid = true;
        if (!form.elements.name.value.trim()) { showError('name', 'Escribe tu nombre.'); valid = false; }
        if (form.elements.phone.value.replace(/\D/g, '').length < 8) { showError('phone', 'Escribe un teléfono válido.'); valid = false; }
        if (!equipment.value) { showError('equipment', 'Elige un equipo o «Tengo otra duda».'); valid = false; }
        if (!valid) return;

        // En computadora se abre una pestaña desde el clic (si se abre después, el navegador la bloquea)
        const tab = isMobile() ? null : window.open('', '_blank');
        setSending(true);

        const body = new FormData(form);
        body.append('page_url', window.location.href);

        let url = null;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body,
            });

            if (response.status === 422) {
                const { errors = {} } = await response.json();
                Object.entries(errors).forEach(([name, messages]) => showError(name, messages[0]));
                tab?.close();
                setSending(false);
                return;
            }

            if (response.ok) {
                ({ url } = await response.json());
            }
        } catch (error) {
            // Sin conexión con el sitio: se sigue a WhatsApp con el mensaje genérico
        }

        url ??= fallbackUrl;

        if (!url) {
            tab?.close();
            generalError.textContent = 'No pudimos abrir WhatsApp. Intenta de nuevo.';
            generalError.hidden = false;
            setSending(false);
            return;
        }

        if (tab && !tab.closed) {
            tab.location.href = url;
        } else {
            window.location.href = url;
        }

        form.reset();
        setSending(false);
        modal.close();
    });
}
