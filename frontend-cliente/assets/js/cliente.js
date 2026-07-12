let prendasCatalogo = [];

document.addEventListener('DOMContentLoaded', () => {
    const contenedorPrendas = document.getElementById('contenedor-prendas');
    const mensajeCarga = document.getElementById('mensaje-carga');
    const mensajeError = document.getElementById('mensaje-error');

    if (contenedorPrendas && mensajeCarga && mensajeError) {
        cargarPrendas(contenedorPrendas, mensajeCarga, mensajeError);
    }

    const destacadasGrid = document.getElementById('inicio-destacadas-grid');
    const destacadasMensaje = document.getElementById('inicio-destacadas-mensaje');

    if (destacadasGrid && destacadasMensaje) {
        cargarPrendasDestacadas(destacadasGrid, destacadasMensaje);
    }

    const detalle = document.getElementById('detalle-contenido');
    const detalleCarga = document.getElementById('detalle-carga');
    const detalleError = document.getElementById('detalle-error');

    if (detalle && detalleCarga && detalleError) {
        cargarDetallePrenda(detalle, detalleCarga, detalleError);
    }

    const solicitud = document.getElementById('solicitud-contenido');
    const solicitudCarga = document.getElementById('solicitud-carga');
    const solicitudError = document.getElementById('solicitud-error');

    if (solicitud && solicitudCarga && solicitudError) {
        prepararSolicitud(solicitud, solicitudCarga, solicitudError);
    }
});

async function cargarPrendas(contenedorPrendas, mensajeCarga, mensajeError) {
    try {
        const respuesta = await fetch('../backend/api/publico/listar-prendas.php');

        if (!respuesta.ok) {
            throw new Error('Respuesta no valida');
        }

        const datos = await respuesta.json();

        if (!datos.correcto || !Array.isArray(datos.prendas)) {
            throw new Error('Estructura no valida');
        }

        prendasCatalogo = datos.prendas.slice();
        configurarFiltrosCatalogo();
        mensajeCarga.hidden = true;
        mensajeError.hidden = true;

        if (!aplicarCategoriaInicialCatalogo()) {
            renderizarCatalogo(prendasCatalogo);
        }
    } catch (error) {
        mensajeCarga.hidden = true;
        contenedorPrendas.replaceChildren();
        mensajeError.hidden = false;
        actualizarTotalCatalogo(0);
    }
}

function configurarFiltrosCatalogo() {
    const formulario = document.getElementById('formulario-filtros-catalogo');
    const botonLimpiar = document.getElementById('boton-limpiar-filtros');

    if (!formulario || formulario.dataset.configurado === '1') {
        return;
    }

    llenarFiltroCatalogo('filtro-categoria', prendasCatalogo, 'categoria');
    llenarFiltroCatalogo('filtro-talla', prendasCatalogo, 'talla');
    llenarFiltroCatalogo('filtro-color', prendasCatalogo, 'color');
    llenarFiltroCatalogo('filtro-tipo-evento', prendasCatalogo, 'tipo_evento');

    formulario.addEventListener('submit', (evento) => evento.preventDefault());
    formulario.addEventListener('input', aplicarFiltrosCatalogo);
    formulario.addEventListener('change', aplicarFiltrosCatalogo);

    if (botonLimpiar) {
        botonLimpiar.addEventListener('click', () => {
            formulario.reset();
            renderizarCatalogo(prendasCatalogo);
        });
    }

    formulario.dataset.configurado = '1';
}

function aplicarCategoriaInicialCatalogo() {
    const parametros = new URLSearchParams(window.location.search);
    const categoriaUrl = parametros.get('categoria');
    const selectCategoria = document.getElementById('filtro-categoria');

    if (!categoriaUrl || !selectCategoria) {
        return false;
    }

    const categoriaNormalizada = normalizarTexto(categoriaUrl).replace(/\s+/g, '');
    const opcion = Array.from(selectCategoria.options).find((elemento) => {
        return normalizarTexto(elemento.textContent).replace(/\s+/g, '') === categoriaNormalizada
            || normalizarTexto(elemento.value).replace(/\s+/g, '') === categoriaNormalizada;
    });

    if (!opcion) {
        return false;
    }

    selectCategoria.value = opcion.value;
    aplicarFiltrosCatalogo();

    return true;
}

function llenarFiltroCatalogo(idSelect, prendas, propiedad) {
    const select = document.getElementById(idSelect);

    if (!select) {
        return;
    }

    const opciones = new Map();

    prendas.forEach((prenda) => {
        const valor = String(prenda[propiedad] || '').trim();
        const llave = normalizarTexto(valor);

        if (valor && !opciones.has(llave)) {
            opciones.set(llave, valor);
        }
    });

    Array.from(opciones.entries())
        .sort((a, b) => a[1].localeCompare(b[1], 'es'))
        .forEach(([llave, valor]) => {
        const opcion = document.createElement('option');
        opcion.value = llave;
        opcion.textContent = valor;
        select.appendChild(opcion);
    });
}

function aplicarFiltrosCatalogo() {
    const formulario = document.getElementById('formulario-filtros-catalogo');

    if (!formulario) {
        renderizarCatalogo(prendasCatalogo);
        return;
    }

    const datos = Object.fromEntries(new FormData(formulario).entries());
    const busqueda = normalizarTexto(datos.busqueda || '');
    const categoria = normalizarTexto(datos.categoria || '');
    const talla = normalizarTexto(datos.talla || '');
    const color = normalizarTexto(datos.color || '');
    const tipoEvento = normalizarTexto(datos.tipo_evento || '');

    const filtradas = prendasCatalogo.filter((prenda) => {
        const coincideBusqueda = !busqueda || normalizarTexto(prenda.nombre || '').includes(busqueda);
        const coincideCategoria = !categoria || normalizarTexto(prenda.categoria || '') === categoria;
        const coincideTalla = !talla || normalizarTexto(prenda.talla || '') === talla;
        const coincideColor = !color || normalizarTexto(prenda.color || '') === color;
        const coincideTipoEvento = !tipoEvento || normalizarTexto(prenda.tipo_evento || '') === tipoEvento;

        return coincideBusqueda
            && coincideCategoria
            && coincideTalla
            && coincideColor
            && coincideTipoEvento;
    });

    renderizarCatalogo(filtradas);
}

function renderizarCatalogo(prendas) {
    const contenedorPrendas = document.getElementById('contenedor-prendas');

    if (!contenedorPrendas) {
        return;
    }

    contenedorPrendas.replaceChildren();
    actualizarTotalCatalogo(prendas.length);

    if (prendasCatalogo.length === 0) {
        contenedorPrendas.appendChild(crearMensajeCatalogo('Por ahora no hay prendas activas para mostrar.'));
        return;
    }

    if (prendas.length === 0) {
        contenedorPrendas.appendChild(crearMensajeCatalogo('No se encontraron prendas.'));
        return;
    }

    const fragmento = document.createDocumentFragment();

    prendas.forEach((prenda) => {
        fragmento.appendChild(crearTarjetaPrenda(prenda));
    });

    contenedorPrendas.appendChild(fragmento);
}

function crearMensajeCatalogo(texto) {
    const mensaje = document.createElement('p');
    mensaje.className = 'mensaje mensaje--vacio';
    mensaje.textContent = texto;
    return mensaje;
}

function actualizarTotalCatalogo(total) {
    const elemento = document.getElementById('catalogo-resultados');

    if (elemento) {
        elemento.textContent = `${total} resultado${total === 1 ? '' : 's'}`;
    }
}

function crearTarjetaPrenda(prenda) {
    const tarjeta = document.createElement('article');
    tarjeta.className = 'tarjeta-prenda';

    const imagenContenedor = document.createElement('div');
    imagenContenedor.className = 'tarjeta-prenda__imagen';

    if (prenda.fotografia_principal) {
        const imagen = document.createElement('img');
        imagen.src = normalizarRutaImagen(prenda.fotografia_principal);
        imagen.alt = prenda.fotografia_texto_alternativo || prenda.nombre || 'Prenda GalaRent';
        imagen.loading = 'lazy';
        imagen.addEventListener('error', () => {
            imagenContenedor.replaceChildren(crearRespaldoImagen());
        });
        imagenContenedor.appendChild(imagen);
    } else {
        imagenContenedor.appendChild(crearRespaldoImagen());
    }

    const contenido = document.createElement('div');
    contenido.className = 'tarjeta-prenda__contenido';

    const nombre = document.createElement('h2');
    nombre.textContent = prenda.nombre || 'Prenda sin nombre';

    const categoria = crearDato('Categoria', prenda.categoria);
    const talla = crearDato('Talla', prenda.talla);
    const color = crearDato('Color', prenda.color);
    const precio = crearDato('Renta', formatearPrecio(prenda.precio_renta));
    const estado = crearBadgeEstadoPrenda(prenda.estado);
    const accion = crearAccionPrenda(prenda);

    contenido.append(nombre, categoria, talla, color, precio, estado, accion);
    tarjeta.append(imagenContenedor, contenido);

    return tarjeta;
}

async function cargarPrendasDestacadas(contenedor, mensaje) {
    try {
        const respuesta = await fetch('../backend/api/publico/listar-prendas.php');

        if (!respuesta.ok) {
            throw new Error('Respuesta no valida');
        }

        const datos = await respuesta.json();

        if (!datos.correcto || !Array.isArray(datos.prendas)) {
            throw new Error('Estructura no valida');
        }

        const prendasDisponibles = datos.prendas
            .filter((prenda) => normalizarEstadoPrenda(prenda.estado) === 'disponible')
            .sort((a, b) => Number(Boolean(b.fotografia_principal)) - Number(Boolean(a.fotografia_principal)))
            .slice(0, 6);

        if (prendasDisponibles.length < 4) {
            const seccion = contenedor.closest('.prendas-destacadas');

            if (seccion) {
                seccion.hidden = true;
            }

            return;
        }

        const fragmento = document.createDocumentFragment();

        prendasDisponibles.forEach((prenda) => {
            fragmento.appendChild(crearTarjetaPrenda(prenda));
        });

        mensaje.hidden = true;
        contenedor.replaceChildren(fragmento);
    } catch (error) {
        const seccion = contenedor.closest('.prendas-destacadas');

        if (seccion) {
            seccion.hidden = true;
        }
    }
}

function crearBadgeEstadoPrenda(estado) {
    const estadoPrenda = normalizarEstadoPrenda(estado);
    const etiquetasEstado = {
        disponible: 'Disponible',
        reservada: 'Reservada',
        rentada: 'Rentada',
        limpieza: 'Limpieza',
        reparacion: 'Reparacion',
        no_disponible: 'No disponible'
    };

    const contenedor = document.createElement('p');
    contenedor.className = 'tarjeta-prenda__estado';

    const etiqueta = document.createElement('strong');
    etiqueta.textContent = 'Estado: ';

    const badge = document.createElement('span');
    badge.className = `estado-prenda estado-prenda--${estadoPrenda}`;
    badge.textContent = etiquetasEstado[estadoPrenda];

    contenedor.append(etiqueta, badge);

    return contenedor;
}

function crearAccionPrenda(prenda) {
    const estadoPrenda = normalizarEstadoPrenda(prenda.estado);

    if (estadoPrenda === 'disponible') {
        const enlace = document.createElement('a');
        enlace.className = 'boton-detalle';
        enlace.href = `detalle-prenda.php?id=${encodeURIComponent(prenda.id_prenda)}`;
        enlace.textContent = 'Ver detalles';

        return enlace;
    }

    const textosAccion = {
        reservada: 'Reservada',
        rentada: 'No disponible',
        limpieza: 'En limpieza',
        reparacion: 'En reparacion',
        no_disponible: 'No disponible'
    };

    const boton = document.createElement('button');
    boton.type = 'button';
    boton.className = 'boton-detalle boton-detalle--deshabilitado';
    boton.disabled = true;
    boton.textContent = textosAccion[estadoPrenda] || 'No disponible';

    return boton;
}

function normalizarEstadoPrenda(estado) {
    const estadoNormalizado = normalizarTexto(estado).replace(/\s+/g, '_');
    const estadosValidos = ['disponible', 'reservada', 'rentada', 'limpieza', 'reparacion', 'no_disponible'];

    return estadosValidos.includes(estadoNormalizado) ? estadoNormalizado : 'no_disponible';
}

async function cargarDetallePrenda(detalle, mensajeCarga, mensajeError) {
    const paginaDetalle = document.querySelector('.detalle');
    const idPrenda = paginaDetalle ? paginaDetalle.dataset.idPrenda : '';

    if (!idPrenda) {
        mostrarErrorDetalle(mensajeCarga, mensajeError, 'Falta el identificador de la prenda.');
        return;
    }

    try {
        const respuesta = await fetch(`../backend/api/publico/detalle-prenda.php?id=${encodeURIComponent(idPrenda)}`);
        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto || !datos.prenda) {
            throw new Error('No se pudo cargar la prenda');
        }

        pintarDetallePrenda(datos.prenda);
        mensajeCarga.hidden = true;
        mensajeError.hidden = true;
        detalle.hidden = false;
    } catch (error) {
        mostrarErrorDetalle(mensajeCarga, mensajeError, 'No fue posible cargar el detalle de la prenda.');
    }
}

function pintarDetallePrenda(prenda) {
    asignarTexto('detalle-codigo', prenda.codigo ? `Codigo: ${prenda.codigo}` : '');
    asignarTexto('detalle-nombre', prenda.nombre || 'Prenda sin nombre');
    asignarTexto('detalle-descripcion', prenda.descripcion || 'Sin descripcion disponible.');
    asignarTexto('detalle-categoria', prenda.categoria || 'No especificado');
    asignarTexto('detalle-talla', prenda.talla || 'No especificado');
    asignarTexto('detalle-color', prenda.color || 'No especificado');
    asignarTexto('detalle-tipo-evento', prenda.tipo_evento || 'No especificado');
    asignarTexto('detalle-precio', formatearPrecio(prenda.precio_renta));
    asignarTexto('detalle-estado', prenda.estado || 'No especificado');

    const enlaceSolicitud = document.getElementById('detalle-solicitar');

    if (enlaceSolicitud) {
        enlaceSolicitud.href = `solicitud.php?id=${encodeURIComponent(prenda.id_prenda)}`;
    }

    pintarFotografias(prenda);
}

function pintarFotografias(prenda) {
    const contenedor = document.getElementById('detalle-fotografias');

    if (!contenedor) {
        return;
    }

    contenedor.replaceChildren();

    if (!Array.isArray(prenda.fotografias) || prenda.fotografias.length === 0) {
        const respaldo = document.createElement('div');
        respaldo.className = 'detalle__foto detalle__foto--respaldo';
        respaldo.appendChild(crearRespaldoImagen());
        contenedor.appendChild(respaldo);
        return;
    }

    const [principal, ...otras] = prenda.fotografias;
    contenedor.appendChild(crearFotoDetalle(principal, prenda, true));

    if (otras.length === 0) {
        return;
    }

    const galeria = document.createElement('div');
    galeria.className = 'detalle__galeria';

    otras.forEach((foto) => {
        galeria.appendChild(crearFotoDetalle(foto, prenda, false));
    });

    contenedor.appendChild(galeria);
}

function crearFotoDetalle(foto, prenda, esPrincipal) {
    const marco = document.createElement('div');
    marco.className = esPrincipal ? 'detalle__foto detalle__foto--principal' : 'detalle__foto';

    const imagen = document.createElement('img');
    imagen.src = normalizarRutaImagen(foto.ruta_archivo);
    imagen.alt = foto.texto_alternativo || prenda.nombre || 'Prenda GalaRent';
    imagen.loading = esPrincipal ? 'eager' : 'lazy';
    imagen.addEventListener('error', () => {
        marco.replaceChildren(crearRespaldoImagen());
        marco.classList.add('detalle__foto--respaldo');
    });

    marco.appendChild(imagen);
    return marco;
}

function asignarTexto(id, texto) {
    const elemento = document.getElementById(id);

    if (elemento) {
        elemento.textContent = texto;
    }
}

function mostrarErrorDetalle(mensajeCarga, mensajeError, texto) {
    mensajeCarga.hidden = true;
    mensajeError.textContent = texto;
    mensajeError.hidden = false;
}

async function prepararSolicitud(contenido, mensajeCarga, mensajeError) {
    const paginaSolicitud = document.querySelector('.solicitud');
    const idPrenda = paginaSolicitud ? paginaSolicitud.dataset.idPrenda : '';

    if (!idPrenda) {
        mostrarErrorSolicitud(mensajeCarga, mensajeError, 'Falta el identificador de la prenda.');
        return;
    }

    try {
        const respuesta = await fetch(`../backend/api/publico/detalle-prenda.php?id=${encodeURIComponent(idPrenda)}`);
        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto || !datos.prenda) {
            throw new Error('No se pudo cargar la prenda');
        }

        pintarResumenSolicitud(datos.prenda);
        configurarFormularioSolicitud(idPrenda);

        const regresar = document.getElementById('solicitud-regresar');

        if (regresar) {
            regresar.href = `detalle-prenda.php?id=${encodeURIComponent(idPrenda)}`;
        }

        mensajeCarga.hidden = true;
        mensajeError.hidden = true;
        contenido.hidden = false;
    } catch (error) {
        mostrarErrorSolicitud(mensajeCarga, mensajeError, 'No fue posible cargar la prenda para la solicitud.');
    }
}

function pintarResumenSolicitud(prenda) {
    asignarTexto('solicitud-prenda-nombre', prenda.nombre || 'Prenda seleccionada');
    asignarTexto(
        'solicitud-prenda-datos',
        `${prenda.categoria || 'Categoria no especificada'} | ${prenda.talla || 'Talla no especificada'} | ${prenda.color || 'Color no especificado'}`
    );
    asignarTexto('solicitud-prenda-precio', `Renta: ${formatearPrecio(prenda.precio_renta)}`);
}

function configurarFormularioSolicitud(idPrenda) {
    const formulario = document.getElementById('formulario-solicitud');

    if (!formulario) {
        return;
    }

    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();
        enviarSolicitud(formulario, idPrenda);
    });
}

async function enviarSolicitud(formulario, idPrenda) {
    const boton = document.getElementById('boton-enviar-solicitud');
    const mensajeError = document.getElementById('formulario-error');
    const mensajeCarga = document.getElementById('formulario-carga');

    if (!boton || !mensajeError || !mensajeCarga) {
        return;
    }

    const datos = Object.fromEntries(new FormData(formulario).entries());
    const errorValidacion = validarDatosSolicitud(datos);

    if (errorValidacion) {
        mensajeCarga.hidden = true;
        mensajeError.textContent = errorValidacion;
        mensajeError.hidden = false;
        return;
    }

    boton.disabled = true;
    mensajeError.hidden = true;
    mensajeCarga.hidden = false;

    try {
        const respuesta = await fetch('../backend/api/publico/crear-solicitud.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id_prenda: Number(idPrenda),
                nombres: datos.nombres.trim(),
                apellidos: datos.apellidos.trim(),
                telefono: datos.telefono.trim(),
                correo: datos.correo.trim(),
                fecha_evento: datos.fecha_evento,
                fecha_inicio: datos.fecha_inicio,
                fecha_fin: datos.fecha_fin,
                observaciones: datos.observaciones.trim(),
            }),
        });
        const resultado = await respuesta.json();

        if (respuesta.ok && resultado.correcto && resultado.folio) {
            window.location.href = `confirmacion.php?folio=${encodeURIComponent(resultado.folio)}`;
            return;
        }

        mensajeError.textContent = obtenerMensajeSolicitud(respuesta.status, resultado.mensaje);
        mensajeError.hidden = false;
    } catch (error) {
        mensajeError.textContent = 'No fue posible enviar la solicitud en este momento.';
        mensajeError.hidden = false;
    } finally {
        mensajeCarga.hidden = true;
        boton.disabled = false;
    }
}

function validarDatosSolicitud(datos) {
    const obligatorios = [
        ['nombres', 'nombres'],
        ['apellidos', 'apellidos'],
        ['telefono', 'telefono'],
        ['correo', 'correo'],
        ['fecha_evento', 'fecha del evento'],
        ['fecha_inicio', 'fecha de inicio'],
        ['fecha_fin', 'fecha de devolucion'],
    ];

    for (const [campo, etiqueta] of obligatorios) {
        if (!String(datos[campo] || '').trim()) {
            return `El campo ${etiqueta} es obligatorio.`;
        }
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(datos.correo.trim())) {
        return 'El correo no tiene un formato valido.';
    }

    if (datos.fecha_inicio > datos.fecha_fin) {
        return 'La fecha de inicio no puede ser posterior a la fecha de devolucion.';
    }

    return '';
}

function obtenerMensajeSolicitud(estadoHttp, mensaje) {
    if (mensaje) {
        return mensaje;
    }

    if (estadoHttp === 400) {
        return 'Revisa los datos capturados e intenta nuevamente.';
    }

    if (estadoHttp === 404) {
        return 'La prenda seleccionada no existe o no esta disponible.';
    }

    if (estadoHttp === 409) {
        return 'La prenda ya tiene una solicitud o renta en las fechas seleccionadas.';
    }

    return 'No fue posible enviar la solicitud en este momento.';
}

function mostrarErrorSolicitud(mensajeCarga, mensajeError, texto) {
    mensajeCarga.hidden = true;
    mensajeError.textContent = texto;
    mensajeError.hidden = false;
}

function crearRespaldoImagen() {
    const respaldo = document.createElement('span');
    respaldo.textContent = 'Sin fotografia';

    return respaldo;
}

function crearDato(etiqueta, valor) {
    const elemento = document.createElement('p');
    const etiquetaElemento = document.createElement('strong');

    etiquetaElemento.textContent = `${etiqueta}: `;
    elemento.appendChild(etiquetaElemento);
    elemento.appendChild(document.createTextNode(valor || 'No especificado'));

    return elemento;
}

function formatearPrecio(valor) {
    const numero = Number(valor);

    if (Number.isNaN(numero)) {
        return 'No especificado';
    }

    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
    }).format(numero);
}

function normalizarTexto(valor) {
    return String(valor)
        .trim()
        .toLocaleLowerCase('es-MX')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
}

function normalizarRutaImagen(ruta) {
    if (/^https?:\/\//i.test(ruta) || ruta.startsWith('/')) {
        return ruta;
    }

    return `../${ruta}`;
}
