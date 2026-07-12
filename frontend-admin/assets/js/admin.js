document.addEventListener('DOMContentLoaded', () => {
    const formularioLogin = document.getElementById('formulario-login');

    if (formularioLogin) {
        configurarLogin(formularioLogin);
    }

    const botonLogout = document.getElementById('boton-logout');

    if (botonLogout) {
        botonLogout.addEventListener('click', cerrarSesion);
    }

    const contenedorSolicitudes = document.getElementById('solicitudes-tabla');
    const solicitudesCarga = document.getElementById('solicitudes-carga');
    const solicitudesError = document.getElementById('solicitudes-error');

    if (contenedorSolicitudes && solicitudesCarga && solicitudesError) {
        cargarSolicitudes(contenedorSolicitudes, solicitudesCarga, solicitudesError);
    }

    const contenedorRentas = document.getElementById('rentas-tabla');
    const rentasCarga = document.getElementById('rentas-carga');
    const rentasError = document.getElementById('rentas-error');

    if (contenedorRentas && rentasCarga && rentasError) {
        cargarRentas(contenedorRentas, rentasCarga, rentasError);
    }

    const detalleSolicitud = document.getElementById('detalle-solicitud-contenido');
    const detalleSolicitudCarga = document.getElementById('detalle-solicitud-carga');
    const detalleSolicitudError = document.getElementById('detalle-solicitud-error');

    if (detalleSolicitud && detalleSolicitudCarga && detalleSolicitudError) {
        configurarAccionesSolicitud();
        cargarDetalleSolicitud(detalleSolicitud, detalleSolicitudCarga, detalleSolicitudError);
    }

    const detalleRenta = document.getElementById('detalle-renta-contenido');
    const detalleRentaCarga = document.getElementById('detalle-renta-carga');
    const detalleRentaError = document.getElementById('detalle-renta-error');

    if (detalleRenta && detalleRentaCarga && detalleRentaError) {
        configurarEntregaRenta();
        configurarDevolucionRenta();
        configurarPagoRenta();
        configurarPenalizacionRenta();
        cargarDetalleRenta(detalleRenta, detalleRentaCarga, detalleRentaError);
    }

    if (document.getElementById('resumen-admin')) {
        cargarResumenAdmin();
    }

    if (document.getElementById('prendas-tabla')) {
        configurarPrendasAdmin();
        cargarPrendasAdmin();
    }

    if (document.getElementById('clientes-tabla')) {
        configurarClientesAdmin();
        cargarClientesAdmin();
    }
});

function configurarLogin(formulario) {
    formulario.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const boton = document.getElementById('boton-login');
        const mensajeError = document.getElementById('login-error');
        const mensajeCarga = document.getElementById('login-carga');
        const datos = Object.fromEntries(new FormData(formulario).entries());
        const usuario = String(datos.usuario || '').trim();
        const password = String(datos.password || '');

        if (!usuario || !password) {
            mostrarMensaje(mensajeError, 'Captura usuario o correo y contrasena.');
            return;
        }

        boton.disabled = true;
        mensajeError.hidden = true;
        mensajeCarga.hidden = false;

        try {
            const respuesta = await fetch('../backend/api/auth/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ usuario, password }),
            });
            const resultado = await respuesta.json();

            if (respuesta.ok && resultado.correcto) {
                window.location.href = 'index.php';
                return;
            }

            mostrarMensaje(mensajeError, mensajeLogin(respuesta.status, resultado.mensaje));
        } catch (error) {
            mostrarMensaje(mensajeError, 'No fue posible iniciar sesion en este momento.');
        } finally {
            mensajeCarga.hidden = true;
            boton.disabled = false;
        }
    });
}

async function cerrarSesion() {
    const boton = document.getElementById('boton-logout');
    const mensajeError = document.getElementById('logout-error');

    boton.disabled = true;

    try {
        const respuesta = await fetch('../backend/api/auth/logout.php', {
            method: 'POST',
        });
        const resultado = await respuesta.json();

        if (respuesta.ok && resultado.correcto) {
            window.location.href = 'login.php';
            return;
        }

        mostrarMensaje(mensajeError, 'No fue posible cerrar sesion.');
    } catch (error) {
        mostrarMensaje(mensajeError, 'No fue posible cerrar sesion.');
    } finally {
        boton.disabled = false;
    }
}

function mensajeLogin(estadoHttp, mensaje) {
    if (mensaje) {
        return mensaje;
    }

    if (estadoHttp === 400) {
        return 'Revisa los datos capturados.';
    }

    if (estadoHttp === 401) {
        return 'Usuario o contrasena invalidos.';
    }

    return 'No fue posible iniciar sesion en este momento.';
}

function mostrarMensaje(elemento, texto) {
    if (!elemento) {
        return;
    }

    elemento.textContent = texto;
    elemento.hidden = false;
}

async function cargarSolicitudes(contenedor, mensajeCarga, mensajeError) {
    try {
        const respuesta = await fetch('../backend/api/solicitudes/listar.php', {
            cache: 'no-store',
            credentials: 'same-origin',
        });

        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto || !Array.isArray(datos.solicitudes)) {
            throw new Error('No se pudieron cargar las solicitudes');
        }

        mensajeCarga.hidden = true;
        mensajeError.hidden = true;
        contenedor.hidden = false;
        contenedor.replaceChildren();

        if (datos.solicitudes.length === 0) {
            const mensaje = document.createElement('p');
            mensaje.className = 'mensaje';
            mensaje.textContent = 'Todavia no hay solicitudes registradas.';
            contenedor.appendChild(mensaje);
            return;
        }

        contenedor.appendChild(crearTablaSolicitudes(datos.solicitudes));
    } catch (error) {
        mensajeCarga.hidden = true;
        contenedor.hidden = true;
        mostrarMensaje(mensajeError, 'No fue posible cargar las solicitudes.');
    }
}

function crearTablaSolicitudes(solicitudes) {
    const tabla = document.createElement('table');
    tabla.className = 'tabla-admin';

    const encabezado = document.createElement('thead');
    const filaEncabezado = document.createElement('tr');
    [
        'Folio',
        'Cliente',
        'Telefono',
        'Correo',
        'Prenda',
        'Evento',
        'Inicio',
        'Devolucion',
        'Estado',
        'Solicitud',
        'Accion',
    ].forEach((texto) => {
        const th = document.createElement('th');
        th.textContent = texto;
        filaEncabezado.appendChild(th);
    });
    encabezado.appendChild(filaEncabezado);

    const cuerpo = document.createElement('tbody');

    solicitudes.forEach((solicitud) => {
        const fila = document.createElement('tr');
        const cliente = `${solicitud.cliente_nombres || ''} ${solicitud.cliente_apellidos || ''}`.trim();
        const prenda = `${solicitud.prenda_nombre || 'Prenda'} (${solicitud.categoria || 'Sin categoria'})`;

        agregarCelda(fila, solicitud.folio);
        agregarCelda(fila, cliente || 'Sin nombre');
        agregarCelda(fila, solicitud.cliente_telefono);
        agregarCelda(fila, solicitud.cliente_correo);
        agregarCelda(fila, prenda);
        agregarCelda(fila, formatearFecha(solicitud.fecha_evento));
        agregarCelda(fila, formatearFecha(solicitud.fecha_inicio));
        agregarCelda(fila, formatearFecha(solicitud.fecha_fin));
        agregarCeldaEstado(fila, solicitud.estado);
        agregarCelda(fila, formatearFechaHora(solicitud.created_at));
        agregarCeldaAccion(fila, solicitud.id_reservacion);

        cuerpo.appendChild(fila);
    });

    tabla.append(encabezado, cuerpo);

    return tabla;
}

function agregarCelda(fila, valor) {
    const celda = document.createElement('td');
    celda.textContent = valor || 'No especificado';
    fila.appendChild(celda);
}

function agregarCeldaEstado(fila, estado) {
    const celda = document.createElement('td');
    const etiqueta = document.createElement('span');
    const estadoTexto = estado || 'sin_estado';

    etiqueta.className = `estado estado--${estadoTexto}`;
    etiqueta.textContent = estadoTexto;
    celda.appendChild(etiqueta);
    fila.appendChild(celda);
}

function agregarCeldaAccion(fila, idReservacion) {
    const celda = document.createElement('td');
    const enlace = document.createElement('a');

    enlace.className = 'admin-link admin-link--tabla';
    enlace.href = `detalle-solicitud.php?id=${encodeURIComponent(idReservacion)}`;
    enlace.textContent = 'Ver detalle';
    celda.appendChild(enlace);
    fila.appendChild(celda);
}

async function cargarRentas(contenedor, mensajeCarga, mensajeError) {
    try {
        const respuesta = await fetch('../backend/api/rentas/listar.php');

        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto || !Array.isArray(datos.rentas)) {
            throw new Error('No se pudieron cargar las rentas');
        }

        mensajeCarga.hidden = true;
        mensajeError.hidden = true;
        contenedor.hidden = false;
        contenedor.replaceChildren();

        if (datos.rentas.length === 0) {
            const mensaje = document.createElement('p');
            mensaje.className = 'mensaje';
            mensaje.textContent = 'Todavia no hay rentas registradas.';
            contenedor.appendChild(mensaje);
            return;
        }

        contenedor.appendChild(crearTablaRentas(datos.rentas));
    } catch (error) {
        mensajeCarga.hidden = true;
        contenedor.hidden = true;
        mostrarMensaje(mensajeError, 'No fue posible cargar las rentas.');
    }
}

function crearTablaRentas(rentas) {
    const tabla = document.createElement('table');
    tabla.className = 'tabla-admin';

    const encabezado = document.createElement('thead');
    const filaEncabezado = document.createElement('tr');
    [
        'Folio',
        'Cliente',
        'Fechas',
        'Prendas',
        'Total',
        'Estado',
        'Accion',
    ].forEach((texto) => {
        const th = document.createElement('th');
        th.textContent = texto;
        filaEncabezado.appendChild(th);
    });
    encabezado.appendChild(filaEncabezado);

    const cuerpo = document.createElement('tbody');

    rentas.forEach((renta) => {
        const fila = document.createElement('tr');
        const fechas = `${formatearFecha(renta.entrega_prevista)} - ${formatearFecha(renta.devolucion_prevista)}`;

        agregarCelda(fila, renta.folio);
        agregarCelda(fila, renta.cliente);
        agregarCelda(fila, fechas);
        agregarCelda(fila, renta.cantidad_prendas);
        agregarCelda(fila, formatearMoneda(renta.total_renta));
        agregarCeldaEstado(fila, renta.estado);
        agregarCeldaAccionRenta(fila, renta.id_renta);
        cuerpo.appendChild(fila);
    });

    tabla.append(encabezado, cuerpo);

    return tabla;
}

function agregarCeldaAccionRenta(fila, idRenta) {
    const celda = document.createElement('td');
    const enlace = document.createElement('a');

    enlace.className = 'admin-link admin-link--tabla';
    enlace.href = `detalle-renta.php?id=${encodeURIComponent(idRenta)}`;
    enlace.textContent = 'Ver detalle';
    celda.appendChild(enlace);
    fila.appendChild(celda);
}

async function cargarDetalleSolicitud(contenedor, mensajeCarga, mensajeError) {
    const pagina = document.querySelector('.detalle-solicitud-page');
    const idSolicitud = pagina ? pagina.dataset.idSolicitud : '';

    if (!idSolicitud) {
        mensajeCarga.hidden = true;
        mostrarMensaje(mensajeError, 'La solicitud indicada no es valida.');
        return;
    }

    try {
        const respuesta = await fetch(`../backend/api/solicitudes/detalle.php?id=${encodeURIComponent(idSolicitud)}`);

        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto || !datos.solicitud) {
            throw new Error(mensajeDetalleSolicitud(respuesta.status, datos.mensaje));
        }

        mostrarDetalleSolicitud(datos.solicitud);
        mensajeCarga.hidden = true;
        mensajeError.hidden = true;
        contenedor.hidden = false;
    } catch (error) {
        mensajeCarga.hidden = true;
        contenedor.hidden = true;
        mostrarMensaje(mensajeError, mensajeSeguroDetalleSolicitud(error));
    }
}

function mostrarDetalleSolicitud(solicitud) {
    const cliente = `${solicitud.cliente_nombres || ''} ${solicitud.cliente_apellidos || ''}`.trim();

    asignarTexto('detalle-folio', solicitud.folio);
    asignarEstadoDetalle('detalle-estado', solicitud.estado);
    asignarTexto('detalle-fecha-evento', formatearFecha(solicitud.fecha_evento));
    asignarTexto('detalle-fecha-inicio', formatearFecha(solicitud.fecha_inicio));
    asignarTexto('detalle-fecha-fin', formatearFecha(solicitud.fecha_fin));
    asignarTexto('detalle-created-at', formatearFechaHora(solicitud.created_at));
    asignarTexto('detalle-cliente', cliente || 'Sin nombre');
    asignarTexto('detalle-telefono', solicitud.cliente_telefono);
    asignarTexto('detalle-correo', solicitud.cliente_correo);
    asignarTexto('detalle-prenda', solicitud.prenda_nombre);
    asignarTexto('detalle-codigo', solicitud.prenda_codigo);
    asignarTexto('detalle-categoria', solicitud.categoria);
    asignarTexto('detalle-talla', solicitud.talla);
    asignarTexto('detalle-color', solicitud.color);
    asignarTexto('detalle-tipo-evento', solicitud.tipo_evento);
    asignarTexto('detalle-observaciones', solicitud.observaciones || 'Sin observaciones.');
    mostrarFotoSolicitud(solicitud.fotografia_principal, solicitud.fotografia_texto_alternativo || solicitud.prenda_nombre);
    mostrarAccionesSolicitud(solicitud);
}

function asignarTexto(idElemento, valor) {
    const elemento = document.getElementById(idElemento);

    if (!elemento) {
        return;
    }

    elemento.textContent = valor || 'No especificado';
}

function asignarEstadoDetalle(idElemento, estado) {
    const elemento = document.getElementById(idElemento);

    if (!elemento) {
        return;
    }

    const etiqueta = document.createElement('span');
    const estadoTexto = estado || 'sin_estado';

    etiqueta.className = `estado estado--${estadoTexto}`;
    etiqueta.textContent = estadoTexto;
    elemento.replaceChildren(etiqueta);
}

function mostrarFotoSolicitud(ruta, textoAlternativo) {
    const contenedor = document.getElementById('detalle-solicitud-foto');

    if (!contenedor) {
        return;
    }

    contenedor.replaceChildren();

    if (!ruta) {
        const mensaje = document.createElement('span');
        mensaje.textContent = 'Sin fotografia';
        contenedor.appendChild(mensaje);
        return;
    }

    const imagen = document.createElement('img');
    imagen.src = normalizarRutaImagenAdmin(ruta);
    imagen.alt = textoAlternativo || 'Fotografia de la prenda';
    imagen.loading = 'lazy';
    imagen.addEventListener('error', () => {
        const mensaje = document.createElement('span');
        mensaje.textContent = 'Sin fotografia disponible';
        contenedor.replaceChildren(mensaje);
    });
    contenedor.appendChild(imagen);
}

function normalizarRutaImagenAdmin(ruta) {
    if (ruta.startsWith('http://') || ruta.startsWith('https://') || ruta.startsWith('/')) {
        return ruta;
    }

    return `../${ruta}`;
}

function mensajeDetalleSolicitud(estadoHttp, mensaje) {
    if (mensaje) {
        return mensaje;
    }

    if (estadoHttp === 400) {
        return 'La solicitud indicada no es valida.';
    }

    if (estadoHttp === 404) {
        return 'La solicitud no existe.';
    }

    return 'No fue posible cargar la solicitud.';
}

function mensajeSeguroDetalleSolicitud(error) {
    const mensajesPermitidos = [
        'El identificador de la solicitud no es valido.',
        'La solicitud indicada no es valida.',
        'La solicitud no existe.',
        'No fue posible consultar la solicitud en este momento.',
        'No fue posible cargar la solicitud.',
    ];

    if (error instanceof Error && mensajesPermitidos.includes(error.message)) {
        return error.message;
    }

    return 'No fue posible cargar la solicitud.';
}

function configurarAccionesSolicitud() {
    const botonConfirmar = document.getElementById('boton-confirmar-solicitud');
    const formularioCancelar = document.getElementById('formulario-cancelar-solicitud');
    const formularioConvertir = document.getElementById('formulario-convertir-renta');

    if (botonConfirmar) {
        botonConfirmar.addEventListener('click', confirmarSolicitud);
    }

    if (formularioCancelar) {
        formularioCancelar.addEventListener('submit', cancelarSolicitud);
    }

    if (formularioConvertir) {
        formularioConvertir.addEventListener('submit', convertirSolicitudEnRenta);
    }
}

function mostrarAccionesSolicitud(solicitud) {
    const contenedorAcciones = document.getElementById('acciones-solicitud');
    const contenedorConversion = document.getElementById('conversion-renta');
    const pagina = document.querySelector('.detalle-solicitud-page');
    const motivo = document.getElementById('motivo-cancelacion');

    if (!contenedorAcciones || !pagina || !contenedorConversion) {
        return;
    }

    pagina.dataset.estadoSolicitud = solicitud.estado || '';
    contenedorAcciones.hidden = solicitud.estado !== 'pendiente';
    contenedorConversion.hidden = solicitud.estado !== 'confirmada';

    if (motivo && solicitud.estado !== 'pendiente') {
        motivo.value = '';
    }

    if (solicitud.estado !== 'confirmada') {
        limpiarFormularioConversion();
    }

    ocultarMensajesAcciones();
}

async function confirmarSolicitud() {
    const pagina = document.querySelector('.detalle-solicitud-page');
    const idSolicitud = pagina ? pagina.dataset.idSolicitud : '';

    if (!idSolicitud) {
        mostrarMensajeAccion('error', 'La solicitud indicada no es valida.');
        return;
    }

    if (!window.confirm('Confirmar esta solicitud pendiente?')) {
        return;
    }

    await ejecutarAccionSolicitud({
        endpoint: '../backend/api/solicitudes/confirmar.php',
        cuerpo: { id_reservacion: Number(idSolicitud) },
        mensajeCargando: 'Confirmando solicitud...',
    });
}

async function cancelarSolicitud(evento) {
    evento.preventDefault();

    const pagina = document.querySelector('.detalle-solicitud-page');
    const idSolicitud = pagina ? pagina.dataset.idSolicitud : '';
    const motivoCampo = document.getElementById('motivo-cancelacion');
    const motivo = motivoCampo ? motivoCampo.value.trim() : '';

    if (!idSolicitud) {
        mostrarMensajeAccion('error', 'La solicitud indicada no es valida.');
        return;
    }

    if (!motivo) {
        mostrarMensajeAccion('error', 'Captura el motivo de cancelacion.');
        return;
    }

    if (!window.confirm('Cancelar esta solicitud pendiente?')) {
        return;
    }

    await ejecutarAccionSolicitud({
        endpoint: '../backend/api/solicitudes/cancelar.php',
        cuerpo: {
            id_reservacion: Number(idSolicitud),
            motivo,
        },
        mensajeCargando: 'Cancelando solicitud...',
    });
}

async function ejecutarAccionSolicitud({ endpoint, cuerpo, mensajeCargando }) {
    const botones = [
        document.getElementById('boton-confirmar-solicitud'),
        document.querySelector('#formulario-cancelar-solicitud button[type="submit"]'),
        document.getElementById('boton-convertir-renta'),
    ].filter(Boolean);

    botones.forEach((boton) => {
        boton.disabled = true;
    });
    mostrarMensajeAccion('exito', mensajeCargando);

    try {
        const respuesta = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(cuerpo),
        });

        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto) {
            throw new Error(mensajeAccionSolicitud(respuesta.status, datos.mensaje));
        }

        const mensajeExito = datos.folio_renta
            ? `${datos.mensaje || 'Solicitud convertida en renta correctamente.'} Folio de renta: ${datos.folio_renta}.`
            : (datos.mensaje || 'Accion realizada correctamente.');
        mostrarMensajeAccion('exito', mensajeExito);
        await recargarDetalleSolicitud();
    } catch (error) {
        mostrarMensajeAccion('error', mensajeSeguroAccionSolicitud(error));
    } finally {
        botones.forEach((boton) => {
            boton.disabled = false;
        });
    }
}

async function recargarDetalleSolicitud() {
    const contenedor = document.getElementById('detalle-solicitud-contenido');
    const mensajeCarga = document.getElementById('detalle-solicitud-carga');
    const mensajeError = document.getElementById('detalle-solicitud-error');

    if (!contenedor || !mensajeCarga || !mensajeError) {
        return;
    }

    await cargarDetalleSolicitud(contenedor, mensajeCarga, mensajeError);
}

function mostrarMensajeAccion(tipo, texto) {
    const mensajeGeneral = document.getElementById('detalle-solicitud-accion');
    const mensajeExito = document.getElementById('acciones-solicitud-exito');
    const mensajeError = document.getElementById('acciones-solicitud-error');

    if (mensajeExito) {
        mensajeExito.hidden = true;
    }

    if (mensajeError) {
        mensajeError.hidden = true;
    }

    if (mensajeGeneral) {
        mensajeGeneral.className = tipo === 'error' ? 'mensaje mensaje--error' : 'mensaje mensaje--exito';
        mensajeGeneral.textContent = texto;
        mensajeGeneral.hidden = false;
    }
}

function ocultarMensajesAcciones() {
    const mensajeExito = document.getElementById('acciones-solicitud-exito');
    const mensajeError = document.getElementById('acciones-solicitud-error');

    if (mensajeExito) {
        mensajeExito.hidden = true;
    }

    if (mensajeError) {
        mensajeError.hidden = true;
    }
}

function mensajeAccionSolicitud(estadoHttp, mensaje) {
    if (mensaje) {
        return mensaje;
    }

    if (estadoHttp === 400) {
        return 'Revisa los datos enviados.';
    }

    if (estadoHttp === 404) {
        return 'La solicitud no existe.';
    }

    if (estadoHttp === 409) {
        return 'La solicitud ya no permite esta accion.';
    }

    return 'No fue posible completar la accion.';
}

function mensajeSeguroAccionSolicitud(error) {
    const mensajesPermitidos = [
        'La solicitud indicada no es valida.',
        'El identificador de la solicitud no es valido.',
        'La solicitud debe enviarse en formato JSON valido.',
        'La solicitud no existe.',
        'Solo se pueden confirmar solicitudes pendientes.',
        'Solo se pueden cancelar solicitudes pendientes.',
        'Solo se pueden convertir solicitudes confirmadas.',
        'La solicitud ya fue convertida en renta.',
        'El cliente no esta activo.',
        'La prenda ya no esta activa.',
        'La prenda no esta disponible para convertirse en renta.',
        'La prenda tiene conflicto de fechas.',
        'Captura el motivo de cancelacion.',
        'El campo deposito requerido debe ser un importe valido.',
        'El campo descuento debe ser un importe valido.',
        'El descuento no puede ser mayor que el subtotal.',
        'No fue posible confirmar la solicitud en este momento.',
        'No fue posible cancelar la solicitud en este momento.',
        'No fue posible convertir la solicitud en renta en este momento.',
        'No fue posible completar la accion.',
        'Revisa los datos enviados.',
        'La solicitud ya no permite esta accion.',
    ];

    if (error instanceof Error && mensajesPermitidos.includes(error.message)) {
        return error.message;
    }

    return 'No fue posible completar la accion.';
}

async function convertirSolicitudEnRenta(evento) {
    evento.preventDefault();

    const pagina = document.querySelector('.detalle-solicitud-page');
    const idSolicitud = pagina ? pagina.dataset.idSolicitud : '';
    const depositoCampo = document.getElementById('deposito-requerido');
    const descuentoCampo = document.getElementById('descuento-renta');
    const observacionesCampo = document.getElementById('observaciones-renta');
    const depositoRequerido = leerImporteFormulario(depositoCampo);
    const descuento = leerImporteFormulario(descuentoCampo);
    const observaciones = observacionesCampo ? observacionesCampo.value.trim() : '';

    if (!idSolicitud) {
        mostrarMensajeAccion('error', 'La solicitud indicada no es valida.');
        return;
    }

    if (depositoRequerido === null || descuento === null) {
        mostrarMensajeAccion('error', 'Revisa los importes capturados.');
        return;
    }

    if (!window.confirm('Convertir esta solicitud confirmada en renta?')) {
        return;
    }

    await ejecutarAccionSolicitud({
        endpoint: '../backend/api/solicitudes/convertir-renta.php',
        cuerpo: {
            id_reservacion: Number(idSolicitud),
            deposito_requerido: depositoRequerido,
            descuento,
            observaciones,
        },
        mensajeCargando: 'Convirtiendo solicitud en renta...',
    });
}

function leerImporteFormulario(campo) {
    if (!campo || campo.value.trim() === '') {
        return 0;
    }

    const valor = Number(campo.value);

    if (!Number.isFinite(valor) || valor < 0) {
        return null;
    }

    return Math.round(valor * 100) / 100;
}

function limpiarFormularioConversion() {
    const depositoCampo = document.getElementById('deposito-requerido');
    const descuentoCampo = document.getElementById('descuento-renta');
    const observacionesCampo = document.getElementById('observaciones-renta');

    if (depositoCampo) {
        depositoCampo.value = '';
    }

    if (descuentoCampo) {
        descuentoCampo.value = '';
    }

    if (observacionesCampo) {
        observacionesCampo.value = '';
    }
}

async function cargarDetalleRenta(contenedor, mensajeCarga, mensajeError) {
    const pagina = document.querySelector('.detalle-renta-page');
    const idRenta = pagina ? pagina.dataset.idRenta : '';

    if (!idRenta) {
        mensajeCarga.hidden = true;
        mostrarMensaje(mensajeError, 'La renta indicada no es valida.');
        return;
    }

    try {
        const respuesta = await fetch(`../backend/api/rentas/detalle.php?id=${encodeURIComponent(idRenta)}`);

        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto || !datos.renta) {
            throw new Error(mensajeDetalleRenta(respuesta.status, datos.mensaje));
        }

        mostrarDetalleRenta(datos);
        mensajeCarga.hidden = true;
        mensajeError.hidden = true;
        contenedor.hidden = false;
    } catch (error) {
        mensajeCarga.hidden = true;
        contenedor.hidden = true;
        mostrarMensaje(mensajeError, mensajeSeguroDetalleRenta(error));
    }
}

function mostrarDetalleRenta(datos) {
    const renta = datos.renta;
    const cliente = `${renta.cliente_nombres || ''} ${renta.cliente_apellidos || ''}`.trim();
    const admin = `${renta.usuario_nombres || ''} ${renta.usuario_apellidos || ''}`.trim();
    const resumen = datos.resumen || {};

    asignarTexto('renta-folio', renta.folio);
    asignarEstadoDetalle('renta-estado', renta.estado);
    asignarTexto('renta-cliente', cliente || 'Sin nombre');
    asignarTexto('renta-telefono', renta.cliente_telefono);
    asignarTexto('renta-correo', renta.cliente_correo);
    asignarTexto('renta-admin', admin || renta.nombre_usuario);
    asignarTexto('renta-tipo-evento', renta.tipo_evento);
    asignarTexto('renta-fecha-evento', formatearFecha(renta.fecha_evento));
    asignarTexto('renta-entrega-prevista', formatearFecha(renta.entrega_prevista));
    asignarTexto('renta-devolucion-prevista', formatearFecha(renta.devolucion_prevista));
    asignarTexto('renta-entrega-real', formatearFechaHora(renta.entrega_real));
    asignarTexto('renta-devolucion-real', formatearFechaHora(renta.devolucion_completa_real));
    asignarTexto('renta-created-at', formatearFechaHora(renta.created_at));
    asignarTexto('renta-subtotal', formatearMoneda(renta.subtotal));
    asignarTexto('renta-descuento', formatearMoneda(renta.descuento));
    asignarTexto('renta-total', formatearMoneda(renta.total_renta));
    asignarTexto('renta-deposito', formatearMoneda(renta.deposito_requerido));
    asignarTexto('renta-estado-deposito', renta.estado_deposito);
    asignarTexto('renta-total-pagado', formatearMoneda(resumen.total_pagado_vigente));
    asignarTexto('renta-total-penalizaciones', formatearMoneda(resumen.total_penalizaciones_vigentes));
    asignarTexto('renta-saldo', formatearMoneda(resumen.saldo_pendiente));
    asignarTexto('renta-observaciones', renta.observaciones || 'Sin observaciones.');

    mostrarTablaPrendasRenta(datos.prendas || []);
    mostrarTablaPagosRenta(datos.pagos || []);
    mostrarTablaPenalizacionesRenta(datos.penalizaciones || []);
    mostrarSeccionEntregaRenta(renta, datos.prendas || []);
    mostrarSeccionDevolucionRenta(renta, datos.prendas || []);
    llenarSelectPenalizacionDetalle(datos.prendas || []);
}

function mostrarTablaPrendasRenta(prendas) {
    const contenedor = document.getElementById('renta-prendas');
    const filas = prendas.map((prenda) => [
        prenda.prenda_codigo,
        prenda.prenda_nombre,
        prenda.categoria,
        prenda.talla,
        prenda.color,
        formatearMoneda(prenda.precio_aplicado),
        prenda.estado_detalle,
    ]);

    renderizarTablaSimple(contenedor, ['Codigo', 'Prenda', 'Categoria', 'Talla', 'Color', 'Precio', 'Estado'], filas, 'No hay prendas registradas.');
}

function mostrarTablaPagosRenta(pagos) {
    const contenedor = document.getElementById('renta-pagos');
    const filas = pagos.map((pago) => [
        formatearFechaHora(pago.fecha_pago),
        pago.tipo,
        pago.metodo_pago,
        formatearMoneda(pago.importe),
        pago.estado,
        pago.referencia,
    ]);

    renderizarTablaSimple(contenedor, ['Fecha', 'Tipo', 'Metodo', 'Importe', 'Estado', 'Referencia'], filas, 'No hay pagos registrados.');
}

function mostrarTablaPenalizacionesRenta(penalizaciones) {
    const contenedor = document.getElementById('renta-penalizaciones');
    const filas = penalizaciones.map((penalizacion) => [
        formatearFechaHora(penalizacion.fecha),
        penalizacion.tipo,
        penalizacion.descripcion,
        formatearMoneda(penalizacion.importe),
        penalizacion.estado,
    ]);

    renderizarTablaSimple(contenedor, ['Fecha', 'Tipo', 'Descripcion', 'Importe', 'Estado'], filas, 'No hay penalizaciones registradas.');
}

function llenarSelectPenalizacionDetalle(prendas) {
    const select = document.getElementById('penalizacion-id-detalle');
    if (!select) return;
    select.replaceChildren();
    const base = document.createElement('option');
    base.value = '';
    base.textContent = 'Sin prenda especifica';
    select.appendChild(base);
    prendas.forEach((prenda) => {
        const opcion = document.createElement('option');
        opcion.value = prenda.id_detalle;
        opcion.textContent = `${prenda.prenda_nombre || 'Prenda'} (${prenda.prenda_codigo || 'Sin codigo'})`;
        select.appendChild(opcion);
    });
}

function renderizarTablaSimple(contenedor, encabezados, filas, mensajeVacio) {
    if (!contenedor) {
        return;
    }

    contenedor.replaceChildren();

    if (filas.length === 0) {
        const mensaje = document.createElement('p');
        mensaje.className = 'mensaje';
        mensaje.textContent = mensajeVacio;
        contenedor.appendChild(mensaje);
        return;
    }

    const tabla = document.createElement('table');
    tabla.className = 'tabla-admin tabla-admin--compacta';
    const thead = document.createElement('thead');
    const trHead = document.createElement('tr');

    encabezados.forEach((texto) => {
        const th = document.createElement('th');
        th.textContent = texto;
        trHead.appendChild(th);
    });
    thead.appendChild(trHead);

    const tbody = document.createElement('tbody');
    filas.forEach((valores) => {
        const tr = document.createElement('tr');
        valores.forEach((valor) => agregarCelda(tr, valor));
        tbody.appendChild(tr);
    });

    tabla.append(thead, tbody);
    contenedor.appendChild(tabla);
}

function mensajeDetalleRenta(estadoHttp, mensaje) {
    if (mensaje) {
        return mensaje;
    }

    if (estadoHttp === 400) {
        return 'La renta indicada no es valida.';
    }

    if (estadoHttp === 404) {
        return 'La renta no existe.';
    }

    return 'No fue posible cargar la renta.';
}

function mensajeSeguroDetalleRenta(error) {
    const mensajesPermitidos = [
        'El identificador de la renta no es valido.',
        'La renta indicada no es valida.',
        'La renta no existe.',
        'No fue posible consultar la renta en este momento.',
        'No fue posible cargar la renta.',
    ];

    if (error instanceof Error && mensajesPermitidos.includes(error.message)) {
        return error.message;
    }

    return 'No fue posible cargar la renta.';
}

function configurarEntregaRenta() {
    const formulario = document.getElementById('formulario-entrega-renta');

    if (!formulario) {
        return;
    }

    formulario.addEventListener('submit', registrarEntregaRenta);
    asignarFechaEntregaActual();
}

function mostrarSeccionEntregaRenta(renta, prendas) {
    const seccion = document.getElementById('entrega-renta');
    const contenedor = document.getElementById('entrega-detalles');

    if (!seccion || !contenedor) {
        return;
    }

    seccion.hidden = renta.estado !== 'confirmada';
    contenedor.replaceChildren();

    if (renta.estado !== 'confirmada') {
        return;
    }

    asignarFechaEntregaActual();

    prendas.forEach((prenda) => {
        contenedor.appendChild(crearCampoEntregaPrenda(prenda));
    });
}

function crearCampoEntregaPrenda(prenda) {
    const articulo = document.createElement('article');
    articulo.className = 'entrega-prenda';
    articulo.dataset.idDetalle = prenda.id_detalle;

    const titulo = document.createElement('h4');
    titulo.textContent = `${prenda.prenda_nombre || 'Prenda'} (${prenda.prenda_codigo || 'Sin codigo'})`;

    const meta = document.createElement('p');
    meta.textContent = `${prenda.categoria || 'Sin categoria'} | ${prenda.talla || 'Sin talla'} | ${prenda.color || 'Sin color'}`;

    const condicionLabel = document.createElement('label');
    condicionLabel.textContent = 'Condicion de entrega';
    const condicion = document.createElement('textarea');
    condicion.name = 'condicion_entrega';
    condicion.rows = 3;
    condicion.placeholder = 'Ejemplo: Sin danos visibles, limpia y completa';
    condicionLabel.appendChild(condicion);

    const observacionesLabel = document.createElement('label');
    observacionesLabel.textContent = 'Observaciones opcionales';
    const observaciones = document.createElement('textarea');
    observaciones.name = 'observaciones';
    observaciones.rows = 3;
    observaciones.placeholder = 'Notas internas opcionales';
    observacionesLabel.appendChild(observaciones);

    articulo.append(titulo, meta, condicionLabel, observacionesLabel);

    return articulo;
}

async function registrarEntregaRenta(evento) {
    evento.preventDefault();

    const pagina = document.querySelector('.detalle-renta-page');
    const idRenta = pagina ? pagina.dataset.idRenta : '';
    const fechaCampo = document.getElementById('fecha-entrega-real');
    const boton = document.getElementById('boton-entregar-renta');
    const detalles = obtenerDetallesEntrega();

    if (!idRenta || detalles === null) {
        mostrarMensajeEntrega('error', 'Captura la condicion de entrega de todas las prendas.');
        return;
    }

    if (!window.confirm('Registrar la entrega y cambiar las prendas a Rentada?')) {
        return;
    }

    boton.disabled = true;
    mostrarMensajeEntrega('exito', 'Registrando entrega...');

    try {
        const respuesta = await fetch('../backend/api/rentas/entregar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id_renta: Number(idRenta),
                fecha_entrega_real: fechaCampo ? fechaCampo.value : '',
                detalles,
            }),
        });

        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.correcto) {
            throw new Error(mensajeEntregaRenta(respuesta.status, datos.mensaje));
        }

        mostrarMensajeEntrega('exito', datos.mensaje || 'Entrega registrada correctamente.');
        await recargarDetalleRenta();
    } catch (error) {
        mostrarMensajeEntrega('error', mensajeSeguroEntregaRenta(error));
    } finally {
        boton.disabled = false;
    }
}

function obtenerDetallesEntrega() {
    const elementos = Array.from(document.querySelectorAll('.entrega-prenda'));

    if (elementos.length === 0) {
        return null;
    }

    const detalles = [];

    for (const elemento of elementos) {
        const condicion = elemento.querySelector('textarea[name="condicion_entrega"]');
        const observaciones = elemento.querySelector('textarea[name="observaciones"]');
        const idDetalle = Number(elemento.dataset.idDetalle);
        const condicionEntrega = condicion ? condicion.value.trim() : '';

        if (!Number.isInteger(idDetalle) || idDetalle <= 0 || !condicionEntrega) {
            return null;
        }

        detalles.push({
            id_detalle: idDetalle,
            condicion_entrega: condicionEntrega,
            observaciones: observaciones ? observaciones.value.trim() : '',
        });
    }

    return detalles;
}

async function recargarDetalleRenta() {
    const contenedor = document.getElementById('detalle-renta-contenido');
    const mensajeCarga = document.getElementById('detalle-renta-carga');
    const mensajeError = document.getElementById('detalle-renta-error');

    if (!contenedor || !mensajeCarga || !mensajeError) {
        return;
    }

    await cargarDetalleRenta(contenedor, mensajeCarga, mensajeError);
}

function asignarFechaEntregaActual() {
    const campo = document.getElementById('fecha-entrega-real');

    if (!campo || campo.value) {
        return;
    }

    const ahora = new Date();
    ahora.setMinutes(ahora.getMinutes() - ahora.getTimezoneOffset());
    campo.value = ahora.toISOString().slice(0, 16);
}

function mostrarMensajeEntrega(tipo, texto) {
    const mensaje = document.getElementById('entrega-renta-mensaje');

    if (!mensaje) {
        return;
    }

    mensaje.className = tipo === 'error' ? 'mensaje mensaje--error' : 'mensaje mensaje--exito';
    mensaje.textContent = texto;
    mensaje.hidden = false;
}

function mensajeEntregaRenta(estadoHttp, mensaje) {
    if (mensaje) {
        return mensaje;
    }

    if (estadoHttp === 400) {
        return 'Revisa los datos de entrega.';
    }

    if (estadoHttp === 404) {
        return 'La renta o alguno de sus detalles no existe.';
    }

    if (estadoHttp === 409) {
        return 'La renta no permite registrar entrega.';
    }

    return 'No fue posible registrar la entrega.';
}

function mensajeSeguroEntregaRenta(error) {
    const mensajesPermitidos = [
        'La fecha de entrega no es valida.',
        'La solicitud debe enviarse en formato JSON valido.',
        'Los datos de entrega no son validos.',
        'Cada detalle de entrega debe ser valido.',
        'Cada prenda debe incluir condicion de entrega.',
        'No repitas detalles de entrega.',
        'La renta no existe.',
        'Solo se pueden entregar rentas confirmadas.',
        'No se puede entregar una renta sin prendas.',
        'Debes capturar la entrega de todas las prendas.',
        'Uno de los detalles no pertenece a la renta.',
        'La renta ya tiene prendas entregadas o no disponibles para entrega.',
        'Una prenda no esta fisicamente apta para entrega.',
        'No fue posible registrar la entrega en este momento.',
        'Revisa los datos de entrega.',
        'La renta o alguno de sus detalles no existe.',
        'La renta no permite registrar entrega.',
        'No fue posible registrar la entrega.',
    ];

    if (error instanceof Error && mensajesPermitidos.includes(error.message)) {
        return error.message;
    }

    return 'No fue posible registrar la entrega.';
}

function configurarDevolucionRenta() {
    const formulario = document.getElementById('formulario-devolucion-renta');
    if (formulario) formulario.addEventListener('submit', registrarDevolucionRenta);
}

function configurarPagoRenta() {
    const formulario = document.getElementById('formulario-pago');
    if (formulario) formulario.addEventListener('submit', registrarPagoRenta);
}

function configurarPenalizacionRenta() {
    const formulario = document.getElementById('formulario-penalizacion');
    if (formulario) formulario.addEventListener('submit', registrarPenalizacionRenta);
}

function mostrarSeccionDevolucionRenta(renta, prendas) {
    const seccion = document.getElementById('devolucion-renta');
    const contenedor = document.getElementById('devolucion-detalles');
    if (!seccion || !contenedor) return;
    seccion.hidden = !['entregada', 'retrasada'].includes(renta.estado);
    contenedor.replaceChildren();
    if (seccion.hidden) return;
    asignarFechaCampoActual('fecha-devolucion-real');
    prendas.forEach((prenda) => contenedor.appendChild(crearCampoDevolucionPrenda(prenda)));
}

function crearCampoDevolucionPrenda(prenda) {
    const articulo = document.createElement('article');
    articulo.className = 'entrega-prenda devolucion-prenda';
    articulo.dataset.idDetalle = prenda.id_detalle;
    const titulo = document.createElement('h4');
    titulo.textContent = `${prenda.prenda_nombre || 'Prenda'} (${prenda.prenda_codigo || 'Sin codigo'})`;
    const condicionLabel = document.createElement('label');
    condicionLabel.textContent = 'Condicion de devolucion';
    const condicion = document.createElement('textarea');
    condicion.name = 'condicion_devolucion';
    condicion.rows = 3;
    condicionLabel.appendChild(condicion);
    const estadoLabel = document.createElement('label');
    estadoLabel.textContent = 'Estado final';
    const estado = document.createElement('select');
    estado.name = 'estado_final_prenda';
    [['limpieza', 'limpieza'], ['reparacion', 'reparacion']].forEach(([valor, texto]) => {
        const opcion = document.createElement('option');
        opcion.value = valor;
        opcion.textContent = texto;
        estado.appendChild(opcion);
    });
    estadoLabel.appendChild(estado);
    const obsLabel = document.createElement('label');
    obsLabel.textContent = 'Observaciones';
    const obs = document.createElement('textarea');
    obs.name = 'observaciones';
    obs.rows = 3;
    obsLabel.appendChild(obs);
    articulo.append(titulo, condicionLabel, estadoLabel, obsLabel);
    return articulo;
}

async function registrarDevolucionRenta(evento) {
    evento.preventDefault();
    const pagina = document.querySelector('.detalle-renta-page');
    const idRenta = pagina ? pagina.dataset.idRenta : '';
    const detalles = Array.from(document.querySelectorAll('.devolucion-prenda')).map((el) => ({
        id_detalle: Number(el.dataset.idDetalle),
        condicion_devolucion: el.querySelector('[name="condicion_devolucion"]').value.trim(),
        estado_final_prenda: el.querySelector('[name="estado_final_prenda"]').value,
        observaciones: el.querySelector('[name="observaciones"]').value.trim(),
    }));
    if (!idRenta || detalles.length === 0 || detalles.some((d) => !d.id_detalle || !d.condicion_devolucion)) {
        mostrarMensajeEntrega('error', 'Captura la condicion de devolucion de todas las prendas.');
        return;
    }
    if (!window.confirm('Registrar devolucion de esta renta?')) return;
    await enviarAccionRenta('../backend/api/rentas/devolver.php', {
        id_renta: Number(idRenta),
        fecha_devolucion_real: document.getElementById('fecha-devolucion-real')?.value || '',
        detalles,
    }, 'Devolucion registrada correctamente.');
}

async function registrarPagoRenta(evento) {
    evento.preventDefault();
    const pagina = document.querySelector('.detalle-renta-page');
    const idRenta = pagina ? pagina.dataset.idRenta : '';
    const datos = Object.fromEntries(new FormData(evento.currentTarget).entries());
    await enviarAccionRenta('../backend/api/pagos/registrar.php', {
        id_renta: Number(idRenta),
        id_metodo_pago: Number(datos.id_metodo_pago || 1),
        tipo: datos.tipo,
        importe: Number(datos.importe || 0),
        fecha_pago: datos.fecha_pago || '',
        observaciones: datos.observaciones || '',
    }, 'Movimiento registrado correctamente.');
    evento.currentTarget.reset();
}

async function registrarPenalizacionRenta(evento) {
    evento.preventDefault();
    const pagina = document.querySelector('.detalle-renta-page');
    const idRenta = pagina ? pagina.dataset.idRenta : '';
    const datos = Object.fromEntries(new FormData(evento.currentTarget).entries());
    await enviarAccionRenta('../backend/api/penalizaciones/registrar.php', {
        id_renta: Number(idRenta),
        id_detalle: datos.id_detalle || '',
        tipo: datos.tipo,
        descripcion: datos.descripcion || '',
        importe: Number(datos.importe || 0),
        fecha: datos.fecha || '',
    }, 'Penalizacion registrada correctamente.');
    evento.currentTarget.reset();
}

async function enviarAccionRenta(endpoint, cuerpo, mensajeExito) {
    try {
        const respuesta = await fetch(endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(cuerpo) });
        if (respuesta.status === 401) { window.location.href = 'login.php'; return; }
        const datos = await respuesta.json();
        if (!respuesta.ok || !datos.correcto) throw new Error(datos.mensaje || 'No fue posible completar la accion.');
        mostrarMensajeEntrega('exito', datos.mensaje || mensajeExito);
        await recargarDetalleRenta();
    } catch (error) {
        mostrarMensajeEntrega('error', error instanceof Error ? error.message : 'No fue posible completar la accion.');
    }
}

function asignarFechaCampoActual(id) {
    const campo = document.getElementById(id);
    if (!campo || campo.value) return;
    const ahora = new Date();
    ahora.setMinutes(ahora.getMinutes() - ahora.getTimezoneOffset());
    campo.value = ahora.toISOString().slice(0, 16);
}

async function cargarResumenAdmin() {
    const contenedor = document.getElementById('resumen-admin');
    try {
        const r = await fetch('../backend/api/admin/resumen.php', {
            cache: 'no-store',
            credentials: 'same-origin',
        });
        if (r.status === 401) { window.location.href = 'login.php'; return; }
        const datos = await r.json();
        if (!r.ok || !datos.correcto) throw new Error();
        contenedor.replaceChildren();
        Object.entries(datos.resumen).forEach(([clave, valor]) => {
            const item = document.createElement('div');
            item.className = 'resumen-tarjeta';
            const titulo = document.createElement('strong');
            titulo.textContent = clave.replaceAll('_', ' ');
            const numero = document.createElement('span');
            numero.textContent = String(valor);
            item.append(titulo, numero);
            contenedor.appendChild(item);
        });
    } catch (e) {
        contenedor.textContent = 'No fue posible cargar el resumen.';
    }
}

let catalogosPrendasAdmin = null;

async function cargarPrendasAdmin() {
    const contenedor = document.getElementById('prendas-tabla');
    const carga = document.getElementById('prendas-carga');
    const error = document.getElementById('prendas-error');
    try {
        const r = await fetch('../backend/api/prendas/listar.php');
        if (r.status === 401) { window.location.href = 'login.php'; return; }
        const datos = await r.json();
        if (!r.ok || !datos.correcto) throw new Error();
        catalogosPrendasAdmin = datos.catalogos;
        llenarSelectsPrenda(datos.catalogos);
        carga.hidden = true; error.hidden = true; contenedor.hidden = false; contenedor.replaceChildren();
        contenedor.appendChild(crearTablaAdminGenerica(['Foto','Codigo','Nombre','Categoria','Precio','Estado','Activo','Accion'], datos.prendas.map((p) => [miniaturaPrendaAdmin(p),p.codigo,p.nombre,p.categoria,formatearMoneda(p.precio_renta),p.estado,p.activo === 1 || p.activo === '1' ? 'Si' : 'No', accionesPrenda(p)])));
    } catch (e) { carga.hidden = true; mostrarMensaje(error, 'No fue posible cargar prendas.'); }
}

function llenarSelectsPrenda(catalogos) {
    [['id_categoria','categorias','id_categoria'],['id_talla','tallas','id_talla'],['id_color','colores','id_color'],['id_tipo_evento','tipos_evento','id_tipo_evento']].forEach(([name, key, idKey]) => {
        const select = document.querySelector(`#formulario-prenda [name="${name}"]`);
        if (!select || select.children.length > 0) return;
        if (name !== 'id_categoria') { const vacia = document.createElement('option'); vacia.value = ''; vacia.textContent = 'No especificado'; select.appendChild(vacia); }
        (catalogos[key] || []).forEach((item) => { const o = document.createElement('option'); o.value = item[idKey]; o.textContent = item.nombre; select.appendChild(o); });
    });
}

function botonEditarPrenda(prenda) {
    const b = document.createElement('button'); b.type = 'button'; b.textContent = 'Editar'; b.addEventListener('click', () => cargarPrendaFormulario(prenda)); return b;
}

function accionesPrenda(prenda) {
    const contenedor = document.createElement('div');
    contenedor.className = 'acciones-linea';
    const editar = botonEditarPrenda(prenda);
    const activo = prenda.activo === 1 || prenda.activo === '1';
    const estado = document.createElement('button');
    estado.type = 'button';
    estado.textContent = activo ? 'Desactivar' : 'Activar';
    estado.addEventListener('click', async () => {
        await enviarFormularioAdmin('../backend/api/prendas/cambiar-estado.php', {
            id_prenda: prenda.id_prenda,
            activo: activo ? 0 : 1,
        }, 'prendas-mensaje');
        cargarPrendasAdmin();
    });
    contenedor.append(editar, estado);
    return contenedor;
}

function miniaturaPrendaAdmin(prenda) {
    const contenedor = document.createElement('div');
    contenedor.className = 'miniatura-prenda-admin';

    if (!prenda.fotografia_principal) {
        contenedor.textContent = 'Sin foto';
        return contenedor;
    }

    const imagen = document.createElement('img');
    imagen.src = normalizarRutaImagenAdmin(prenda.fotografia_principal);
    imagen.alt = prenda.fotografia_texto_alternativo || prenda.nombre || 'Imagen de prenda';
    imagen.loading = 'lazy';
    imagen.addEventListener('error', () => {
        contenedor.textContent = 'Sin foto';
    });
    contenedor.appendChild(imagen);

    return contenedor;
}

function cargarPrendaFormulario(p) {
    const f = document.getElementById('formulario-prenda');
    ['id_prenda','codigo','nombre','id_categoria','id_talla','id_color','id_tipo_evento','precio_renta','estado','fotografia_principal'].forEach((k) => { const el = f.elements[k]; if (el) el.value = p[k] || ''; });
}

function configurarPrendasAdmin() {
    const f = document.getElementById('formulario-prenda');
    f.addEventListener('submit', async (e) => {
        e.preventDefault(); const d = Object.fromEntries(new FormData(f).entries()); const endpoint = d.id_prenda ? '../backend/api/prendas/editar.php' : '../backend/api/prendas/crear.php';
        await enviarFormularioAdmin(endpoint, d, 'prendas-mensaje'); f.reset(); cargarPrendasAdmin();
    });
}

async function cargarClientesAdmin() {
    const contenedor = document.getElementById('clientes-tabla');
    const carga = document.getElementById('clientes-carga');
    const error = document.getElementById('clientes-error');
    const busqueda = document.getElementById('clientes-busqueda');
    const buscar = busqueda ? busqueda.value.trim() : '';
    const url = buscar
        ? `../backend/api/clientes/listar.php?buscar=${encodeURIComponent(buscar)}`
        : '../backend/api/clientes/listar.php';

    try {
        const r = await fetch(url);
        if (r.status === 401) { window.location.href = 'login.php'; return; }
        const datos = await r.json();
        if (!r.ok || !datos.correcto || !Array.isArray(datos.clientes)) throw new Error();
        carga.hidden = true;
        error.hidden = true;
        contenedor.hidden = false;
        contenedor.replaceChildren();
        if (datos.clientes.length === 0) {
            const mensaje = document.createElement('p');
            mensaje.className = 'mensaje';
            mensaje.textContent = 'No se encontraron clientes.';
            contenedor.appendChild(mensaje);
            return;
        }
        contenedor.appendChild(crearTablaAdminGenerica(['Cliente','Telefono','Correo','Activo','Accion'], datos.clientes.map((c)=>[`${c.nombres} ${c.apellidos}`,c.telefono,c.correo,c.activo==='1'||c.activo===1?'Si':'No',botonEditarCliente(c.id_cliente)])));
    } catch(e) {
        carga.hidden = true;
        mostrarMensaje(error,'No fue posible cargar clientes.');
    }
}

function botonEditarCliente(id) { const b=document.createElement('button'); b.type='button'; b.textContent='Ver'; b.addEventListener('click',()=>cargarClienteDetalle(id)); return b; }

async function cargarClienteDetalle(id) {
    const r = await fetch(`../backend/api/clientes/detalle.php?id=${encodeURIComponent(id)}`);
    if (r.status === 401) { window.location.href = 'login.php'; return; }
    const datos = await r.json();
    if (!r.ok || !datos.correcto) return;
    const f = document.getElementById('formulario-cliente');
    Object.entries(datos.cliente).forEach(([k,v]) => { if (f.elements[k]) f.elements[k].value = v || ''; });
    actualizarModoFormularioCliente();
    const cont = document.getElementById('cliente-rentas');
    cont.replaceChildren();
    cont.appendChild(crearTablaAdminGenerica(['Folio','Estado','Total'], datos.rentas.map((renta)=>[renta.folio,renta.estado,formatearMoneda(renta.total_renta)])));
}

function configurarClientesAdmin() {
    const f = document.getElementById('formulario-cliente');
    const botonNuevo = document.getElementById('boton-nuevo-cliente');
    const formularioBusqueda = document.getElementById('formulario-buscar-clientes');
    const botonLimpiar = document.getElementById('boton-limpiar-clientes');

    if (botonNuevo) {
        botonNuevo.addEventListener('click', limpiarFormularioCliente);
    }

    if (formularioBusqueda) {
        formularioBusqueda.addEventListener('submit', (e) => {
            e.preventDefault();
            cargarClientesAdmin();
        });
    }

    if (botonLimpiar) {
        botonLimpiar.addEventListener('click', () => {
            const busqueda = document.getElementById('clientes-busqueda');
            if (busqueda) busqueda.value = '';
            cargarClientesAdmin();
        });
    }

    actualizarModoFormularioCliente();
    f.addEventListener('submit', async(e) => {
        e.preventDefault();
        const botonGuardar = document.getElementById('boton-guardar-cliente');
        const d = Object.fromEntries(new FormData(f).entries());
        const esEdicion = Boolean(String(d.id_cliente || '').trim());
        const endpoint = esEdicion ? '../backend/api/clientes/editar.php' : '../backend/api/clientes/crear.php';

        if (botonGuardar) botonGuardar.disabled = true;
        const guardado = await enviarFormularioAdmin(endpoint, d, 'clientes-mensaje');
        if (guardado) {
            if (!esEdicion) limpiarFormularioCliente();
            cargarClientesAdmin();
        }
        if (botonGuardar) botonGuardar.disabled = false;
    });
}

async function enviarFormularioAdmin(endpoint, datos, idMensaje) {
    const mensaje=document.getElementById(idMensaje);
    try {
        const r=await fetch(endpoint,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(datos)});
        if(r.status===401){window.location.href='login.php';return false;}
        const j=await r.json();
        if(!r.ok||!j.correcto) throw new Error(j.mensaje||'No fue posible guardar.');
        if (mensaje) mensaje.className='mensaje mensaje--exito';
        mostrarMensaje(mensaje,j.mensaje||'Guardado correctamente.');
        return true;
    } catch(e) {
        if (mensaje) mensaje.className='mensaje mensaje--error';
        mostrarMensaje(mensaje,e instanceof Error?e.message:'No fue posible guardar.');
        return false;
    }
}

function limpiarFormularioCliente() {
    const f = document.getElementById('formulario-cliente');
    const cont = document.getElementById('cliente-rentas');
    if (f) f.reset();
    if (f && f.elements.id_cliente) f.elements.id_cliente.value = '';
    if (cont) cont.replaceChildren();
    actualizarModoFormularioCliente();
}

function actualizarModoFormularioCliente() {
    const f = document.getElementById('formulario-cliente');
    const botonGuardar = document.getElementById('boton-guardar-cliente');
    if (!f || !botonGuardar) return;
    const esEdicion = Boolean(String(f.elements.id_cliente?.value || '').trim());
    botonGuardar.textContent = esEdicion ? 'Guardar cambios' : 'Registrar cliente';
}

function crearTablaAdminGenerica(encabezados, filas) {
    const tabla=document.createElement('table'); tabla.className='tabla-admin tabla-admin--compacta'; const thead=document.createElement('thead'); const trh=document.createElement('tr'); encabezados.forEach((h)=>{const th=document.createElement('th'); th.textContent=h; trh.appendChild(th);}); thead.appendChild(trh); const tbody=document.createElement('tbody'); filas.forEach((fila)=>{const tr=document.createElement('tr'); fila.forEach((v)=>{const td=document.createElement('td'); if(v instanceof Node) td.appendChild(v); else td.textContent=v||'No especificado'; tr.appendChild(td);}); tbody.appendChild(tr);}); tabla.append(thead,tbody); return tabla;
}

function formatearFecha(valor) {
    if (!valor) {
        return 'No especificado';
    }

    const fecha = new Date(`${valor}T00:00:00`);

    if (Number.isNaN(fecha.getTime())) {
        return valor;
    }

    return new Intl.DateTimeFormat('es-MX').format(fecha);
}

function formatearMoneda(valor) {
    const numero = Number(valor);

    if (!Number.isFinite(numero)) {
        return '$0.00';
    }

    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
    }).format(numero);
}

function formatearFechaHora(valor) {
    if (!valor) {
        return 'No especificado';
    }

    const fecha = new Date(valor.replace(' ', 'T'));

    if (Number.isNaN(fecha.getTime())) {
        return valor;
    }

    return new Intl.DateTimeFormat('es-MX', {
        dateStyle: 'short',
        timeStyle: 'short',
    }).format(fecha);
}
