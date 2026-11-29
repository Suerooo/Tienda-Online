const formulario = document.getElementById('buscador');
const buscador = document.getElementById('buscar');
const lista = document.getElementById('sugerencias');
const estado = document.getElementById('estado-busqueda');
let espera;
let peticion;
let opciones = [];
let seleccion = -1;

function cerrarSugerencias() {
    clearTimeout(espera);
    peticion?.abort();
    lista.replaceChildren();
    lista.hidden = true;
    buscador.setAttribute('aria-expanded', 'false');
    buscador.removeAttribute('aria-activedescendant');
    estado.textContent = '';
    estado.className = 'solo-lector';
    opciones = [];
    seleccion = -1;
}

function mostrarMensaje(texto) {
    estado.className = 'mensaje-busqueda';
    estado.textContent = texto;
}

async function cargarSugerencias(texto) {
    const controlador = new AbortController();
    peticion = controlador;

    try {
        const respuesta = await fetch('buscar.php?q=' + encodeURIComponent(texto), {
            signal: controlador.signal
        });
        if (!respuesta.ok) {
            throw new Error('No se pudo completar la búsqueda');
        }
        const resultados = await respuesta.json();
        if (controlador.signal.aborted) {
            return;
        }
        if (resultados.length === 0) {
            mostrarMensaje('No hay sugerencias para esta búsqueda.');
            return;
        }

        opciones = resultados.map((producto, indice) => {
            const fila = document.createElement('li');
            fila.setAttribute('role', 'presentation');
            const enlace = document.createElement('a');
            enlace.href = producto.url;
            enlace.id = 'sugerencia-' + indice;
            enlace.tabIndex = -1;
            enlace.setAttribute('role', 'option');
            enlace.setAttribute('aria-selected', 'false');

            const nombre = document.createElement('span');
            nombre.textContent = producto.nombre;
            const precio = document.createElement('strong');
            precio.textContent = producto.precio;
            enlace.append(nombre, precio);
            fila.append(enlace);
            lista.append(fila);
            return enlace;
        });

        lista.hidden = false;
        buscador.setAttribute('aria-expanded', 'true');
        estado.textContent = resultados.length + (resultados.length === 1 ? ' sugerencia.' : ' sugerencias.');
    } catch (error) {
        if (!controlador.signal.aborted) {
            mostrarMensaje('No se pudieron cargar las sugerencias.');
        }
    }
}

buscador.addEventListener('input', () => {
    cerrarSugerencias();
    const texto = buscador.value.trim();
    if (texto.length >= 2) {
        espera = setTimeout(() => cargarSugerencias(texto), 300);
    }
});

buscador.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape') {
        if (!lista.hidden || estado.textContent) {
            evento.preventDefault();
        }
        cerrarSugerencias();
    }
    if (opciones.length === 0) {
        return;
    }
    if (evento.key === 'Enter' && seleccion >= 0) {
        evento.preventDefault();
        location.href = opciones[seleccion].href;
    }
    if (evento.key === 'ArrowDown' || evento.key === 'ArrowUp') {
        evento.preventDefault();
        if (seleccion >= 0) {
            opciones[seleccion].setAttribute('aria-selected', 'false');
        }
        if (evento.key === 'ArrowDown') {
            seleccion = (seleccion + 1) % opciones.length;
        } else {
            seleccion = seleccion <= 0 ? opciones.length - 1 : seleccion - 1;
        }
        const opcion = opciones[seleccion];
        opcion.setAttribute('aria-selected', 'true');
        buscador.setAttribute('aria-activedescendant', opcion.id);
        opcion.scrollIntoView({block: 'nearest'});
    }
});

document.addEventListener('focusin', (evento) => {
    if (!formulario.contains(evento.target)) {
        cerrarSugerencias();
    }
});

document.addEventListener('click', (evento) => {
    if (!formulario.contains(evento.target)) {
        cerrarSugerencias();
    }
});
