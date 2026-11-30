/**
 * JavaScript del sistema (sin librerías externas).
 *  - Menú lateral en pantallas pequeñas
 *  - Diálogo de confirmación para acciones destructivas
 *  - Agregar / quitar padrinos en el formulario
 *  - Buscador rápido del inicio
 */

// ---------- Menú lateral móvil ----------
function iniciarMenu() {
    const menu = document.querySelector('[data-menu]');
    const fondo = document.querySelector('[data-menu-fondo]');
    if (!menu) return;
    const abrir = (si) => {
        menu.classList.toggle('-translate-x-full', !si);
        fondo.hidden = !si;
    };
    document.querySelector('[data-menu-abrir]')?.addEventListener('click', () => abrir(true));
    document.querySelector('[data-menu-cerrar]')?.addEventListener('click', () => abrir(false));
    fondo?.addEventListener('click', () => abrir(false));
}

// ---------- Confirmaciones ----------
function iniciarConfirmaciones() {
    const dialogo = document.getElementById('dialogo-confirmar');
    if (!dialogo) return;
    let formularioPendiente = null;

    document.addEventListener('submit', (evento) => {
        const form = evento.target;
        if (!form.matches('form[data-confirmar]') || form.dataset.confirmado === '1') return;
        evento.preventDefault();
        formularioPendiente = form;
        dialogo.querySelector('[data-dialogo-titulo]').textContent = form.dataset.confirmarTitulo || '¿Está seguro?';
        dialogo.querySelector('[data-dialogo-mensaje]').textContent = form.dataset.confirmar;
        const aceptar = dialogo.querySelector('[data-dialogo-aceptar]');
        aceptar.textContent = form.dataset.confirmarBoton || 'Confirmar';
        const peligro = form.dataset.confirmarPeligro !== '0';
        aceptar.classList.toggle('bg-vino', peligro);
        aceptar.classList.toggle('hover:bg-vino/85', peligro);
        aceptar.classList.toggle('bg-cafe', !peligro);
        aceptar.classList.toggle('hover:bg-cafe-medio', !peligro);
        dialogo.showModal();
        dialogo.querySelector('[data-dialogo-cancelar]').focus();
    });

    dialogo.querySelector('[data-dialogo-cancelar]').addEventListener('click', () => dialogo.close());
    dialogo.querySelector('[data-dialogo-aceptar]').addEventListener('click', () => {
        if (!formularioPendiente) return;
        formularioPendiente.dataset.confirmado = '1';
        dialogo.close();
        formularioPendiente.requestSubmit ? formularioPendiente.requestSubmit() : formularioPendiente.submit();
    });
}

// ---------- Padrinos ----------
function iniciarPadrinos() {
    const contenedor = document.querySelector('[data-padrinos]');
    if (!contenedor) return;
    const lista = contenedor.querySelector('[data-padrinos-lista]');
    const plantilla = contenedor.querySelector('template[data-padrino-plantilla]');
    const vacio = contenedor.querySelector('[data-padrinos-vacio]');

    const renumerar = () => {
        const filas = lista.querySelectorAll('[data-padrino]');
        filas.forEach((fila, i) => {
            fila.querySelector('[data-padrino-numero]').textContent = `Padrino ${i + 1}`;
            const input = fila.querySelector('input');
            input.id = `padrino-${i + 1}`;
            fila.querySelector('label').htmlFor = input.id;
        });
        vacio.hidden = filas.length > 0;
    };

    contenedor.querySelector('[data-padrino-agregar]').addEventListener('click', () => {
        const fila = plantilla.content.firstElementChild.cloneNode(true);
        lista.appendChild(fila);
        renumerar();
        fila.querySelector('input').focus();
    });

    lista.addEventListener('click', (evento) => {
        const boton = evento.target.closest('[data-padrino-quitar]');
        if (!boton) return;
        boton.closest('[data-padrino]').remove();
        renumerar();
    });

    renumerar();
}

// ---------- Buscador rápido ----------
function iniciarBuscadorRapido() {
    const raiz = document.querySelector('[data-buscador-rapido]');
    if (!raiz) return;
    const input = raiz.querySelector('input');
    const lista = raiz.querySelector('[data-resultados]');
    let temporizador;
    let ultimo = '';
    let activo = -1;

    const escapar = (t) => String(t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const enlaces = () => [...lista.querySelectorAll('a')];
    const marcar = (i) => {
        const items = enlaces();
        items.forEach((a, j) => a.classList.toggle('bg-crema', j === i));
        activo = i;
        items[i]?.scrollIntoView({ block: 'nearest' });
    };

    const mostrar = (resultados, texto) => {
        activo = -1;
        if (texto.length < 2) { lista.hidden = true; lista.innerHTML = ''; return; }
        if (resultados.length === 0) {
            lista.innerHTML = `<p class="px-4 py-3 text-sm text-cafe-claro">No se encontraron bautizados con «${escapar(texto)}».</p>`;
        } else {
            lista.innerHTML = resultados.map((r) => `
                <a href="${escapar(r.url)}" role="option" class="block px-4 py-2.5 hover:bg-crema focus:bg-crema focus:outline-none">
                    <span class="block font-medium text-cafe">${escapar(r.nombre)}</span>
                    <span class="block text-xs text-cafe-claro">${escapar(r.detalle)}</span>
                </a>`).join('');
        }
        lista.hidden = false;
    };

    input.addEventListener('input', () => {
        clearTimeout(temporizador);
        const texto = input.value.trim();
        temporizador = setTimeout(async () => {
            if (texto === ultimo) return;
            ultimo = texto;
            if (texto.length < 2) return mostrar([], texto);
            try {
                const resp = await fetch(`${raiz.dataset.url}?q=${encodeURIComponent(texto)}`, { headers: { Accept: 'application/json' } });
                if (resp.ok && input.value.trim() === texto) mostrar(await resp.json(), texto);
            } catch {
                lista.innerHTML = '<p class="px-4 py-3 text-sm text-vino">No se pudo realizar la búsqueda.</p>';
                lista.hidden = false;
            }
        }, 200);
    });

    input.addEventListener('keydown', (e) => {
        const items = enlaces();
        if (e.key === 'ArrowDown' && items.length) { e.preventDefault(); marcar(Math.min(activo + 1, items.length - 1)); }
        else if (e.key === 'ArrowUp' && items.length) { e.preventDefault(); marcar(Math.max(activo - 1, 0)); }
        else if (e.key === 'Enter' && activo >= 0) { e.preventDefault(); items[activo].click(); }
        else if (e.key === 'Escape') { lista.hidden = true; }
    });

    document.addEventListener('click', (e) => { if (!raiz.contains(e.target)) lista.hidden = true; });
    input.addEventListener('focus', () => { if (lista.innerHTML.trim()) lista.hidden = false; });
}

// ---------- Selección de registros para imprimir varias actas ----------
function iniciarSeleccionActas() {
    const barra = document.querySelector('[data-seleccion]');
    if (!barra) return;
    const CLAVE = 'bautismos.seleccion-actas';
    const maximo = Number(barra.dataset.maximo) || 100;
    const casillas = [...document.querySelectorAll('[data-seleccionar-registro]')];
    const todas = document.querySelector('[data-seleccionar-pagina]');
    const aviso = barra.querySelector('[data-seleccion-aviso]');

    // La selección se guarda en la pestaña (sessionStorage) para conservarla entre páginas y filtros.
    const leer = () => {
        try { return JSON.parse(sessionStorage.getItem(CLAVE)) || []; } catch { return []; }
    };
    const guardar = (ids) => {
        try { sessionStorage.setItem(CLAVE, JSON.stringify(ids)); } catch { /* sin almacenamiento: solo esta página */ }
    };
    let seleccion = leer();

    const pintar = () => {
        casillas.forEach((c) => { c.checked = seleccion.includes(c.value); });
        const marcadas = casillas.filter((c) => c.checked).length;
        if (todas) {
            todas.checked = casillas.length > 0 && marcadas === casillas.length;
            todas.indeterminate = marcadas > 0 && marcadas < casillas.length;
        }
        const n = seleccion.length;
        barra.hidden = n === 0;
        barra.querySelector('[data-seleccion-total]').textContent = n;
        barra.querySelector('[data-seleccion-texto]').textContent = n === 1 ? 'registro seleccionado' : 'registros seleccionados';
        const imprimir = barra.querySelector('[data-seleccion-imprimir]');
        imprimir.lastChild.textContent = n === 1 ? ' Imprimir acta' : ` Imprimir ${n} actas`;
        aviso.hidden = n <= maximo;
        aviso.textContent = `Máximo ${maximo} actas por impresión.`;
        imprimir.disabled = n === 0 || n > maximo;
    };

    const cambiar = (id, marcar) => {
        seleccion = seleccion.filter((x) => x !== id);
        if (marcar) seleccion.push(id);
    };

    casillas.forEach((c) => c.addEventListener('change', () => { cambiar(c.value, c.checked); guardar(seleccion); pintar(); }));
    todas?.addEventListener('change', () => {
        casillas.forEach((c) => cambiar(c.value, todas.checked));
        guardar(seleccion); pintar();
    });
    barra.querySelector('[data-seleccion-limpiar]').addEventListener('click', () => { seleccion = []; guardar(seleccion); pintar(); });
    barra.querySelector('[data-seleccion-imprimir]').addEventListener('click', () => {
        if (seleccion.length === 0 || seleccion.length > maximo) return;
        const params = new URLSearchParams();
        seleccion.forEach((id) => params.append('ids[]', id));
        window.location.href = `${barra.dataset.url}?${params}`;
    });

    pintar();
}

document.addEventListener('DOMContentLoaded', () => {
    iniciarSeleccionActas();
    iniciarMenu();
    iniciarConfirmaciones();
    iniciarPadrinos();
    iniciarBuscadorRapido();
});
