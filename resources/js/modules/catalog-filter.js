/**
 * Filtro por tipo de equipo en /productos, sin recargar la página.
 *
 * El servidor manda todos los equipos de la categoría y oculta los que no son
 * del tipo activo. Aquí solo se cambia cuál tipo se ve, con un fundido corto,
 * y se actualiza la URL (?tipo=) para que el enlace se pueda compartir.
 * Sin JavaScript, los filtros siguen funcionando como enlaces normales.
 */
const FADE_MS = 180;

export function initCatalogFilter() {
    const catalog = document.querySelector('[data-catalog]');

    if (!catalog) {
        return;
    }

    const pills = catalog.querySelectorAll('[data-filter]');
    const grid = catalog.querySelector('[data-catalog-grid]');
    const empty = catalog.querySelector('[data-catalog-empty]');
    const cards = grid ? grid.querySelectorAll('[data-type]') : [];
    let timer = null;

    const show = (type) => {
        let visible = 0;

        cards.forEach((card) => {
            const match = card.dataset.type === type;
            card.hidden = !match;
            visible += match ? 1 : 0;
        });

        if (empty) {
            empty.hidden = visible > 0;
        }
    };

    pills.forEach((pill) => {
        pill.addEventListener('click', (event) => {
            // Ctrl/Cmd + clic o clic central: abrir en otra pestaña como siempre
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
                return;
            }

            event.preventDefault();

            if (pill.classList.contains('is-active')) {
                return;
            }

            pills.forEach((item) => {
                const active = item === pill;
                item.classList.toggle('is-active', active);
                active ? item.setAttribute('aria-current', 'true') : item.removeAttribute('aria-current');
            });

            const url = new URL(pill.href);
            history.replaceState(null, '', url.pathname + url.search);

            clearTimeout(timer);
            catalog.classList.add('is-filtering');

            timer = setTimeout(() => {
                show(pill.dataset.filter);
                catalog.classList.remove('is-filtering');
            }, FADE_MS);
        });
    });
}
