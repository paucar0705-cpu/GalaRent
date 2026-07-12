# ESPECIFICACIÓN MAESTRA DE GALARENT

**Versión:** 2.0  
**Tipo de proyecto:** Caso didáctico universitario  
**Estado:** Documento base para diseño y desarrollo  
**Base de datos:** MySQL/MariaDB  
**Objetivo del documento:** Servir como única fuente de contexto, requerimientos, alcance, arquitectura, reglas, módulos, decisiones y plan de trabajo para desarrollar GalaRent con apoyo de Codex.

---

# 1. Propósito del documento

Este archivo reúne en un solo lugar toda la información necesaria para construir **GalaRent** sin depender de varios documentos separados.

Codex deberá leer este archivo antes de realizar cambios importantes. El archivo contiene:

- Contexto general.
- Alcance de la primera versión.
- Tipos de usuario.
- Separación entre cliente y administrador.
- Funciones del frontend público.
- Funciones del frontend administrativo.
- Funciones del backend compartido.
- Reglas de negocio.
- Requerimientos funcionales y no funcionales.
- Resumen de la base de datos existente.
- Ajustes pendientes en el SQL.
- Arquitectura del proyecto.
- Orden de desarrollo.
- Criterios de aceptación.
- Pruebas.
- Restricciones para Codex.
- Estado actual y próximos pasos.

Este documento debe mantenerse actualizado conforme avance el proyecto.

---

# 2. Descripción general

GalaRent es un sistema web para una boutique simulada dedicada a la renta de vestidos, trajes y accesorios para eventos sociales.

La aplicación permitirá que una persona visite un catálogo público, consulte prendas, seleccione fechas y envíe una solicitud de renta sin crear una cuenta.

El administrador recibirá las solicitudes y será responsable de toda la operación interna:

- Revisar clientes.
- Confirmar o rechazar solicitudes.
- Administrar prendas.
- Administrar categorías y catálogos.
- Registrar rentas.
- Controlar pagos y depósitos.
- Registrar entregas.
- Registrar devoluciones.
- Registrar penalizaciones.
- Consultar información básica del negocio.

El proyecto es una simulación académica. No pretende reproducir toda la complejidad de una empresa real.

La prioridad es crear un sistema:

- Funcional.
- Intuitivo.
- Seguro dentro del alcance académico.
- Fácil de explicar.
- Fácil de probar.
- Viable en el tiempo disponible.
- Sin funciones innecesarias.

---

# 3. Decisiones principales del proyecto

Las siguientes decisiones están aprobadas y no deben cambiarse sin una razón justificada.

## 3.1 Solo existen dos partes

GalaRent tendrá únicamente:

1. **Parte del cliente.**
2. **Parte del administrador.**

No habrá un rol separado de empleado en la primera versión.

Las actividades que normalmente realizaría un empleado serán realizadas por el administrador.

## 3.2 El cliente no crea una cuenta

El cliente no tendrá:

- Registro de usuario.
- Contraseña.
- Inicio de sesión.
- Recuperación de contraseña.
- Panel personal.
- Historial privado dentro de la web.

El cliente podrá:

- Visitar el sitio.
- Ver el catálogo.
- Consultar detalles.
- Seleccionar fechas.
- Llenar una solicitud.
- Proporcionar nombre, apellidos, teléfono y correo.
- Enviar la solicitud al administrador.

## 3.3 El administrador sí inicia sesión

El administrador tendrá acceso protegido mediante usuario y contraseña.

El administrador podrá realizar todas las operaciones internas.

## 3.4 Dos frontends y un backend compartido

La arquitectura acordada es:

```text
Frontend del cliente ─────────┐
                              ├── Backend compartido ─── Base de datos MySQL
Frontend administrativo ──────┘
```

Esto permite separar visualmente ambas partes sin duplicar toda la lógica del sistema.

## 3.5 Una sola base de datos

Ambos frontends usarán el mismo backend y la misma base de datos `galarent`.

## 3.6 Un solo archivo de documentación

Este archivo es la documentación maestra.

No se crearán varios archivos Markdown con información repetida.

---

# 4. Objetivo general

Desarrollar una aplicación web que permita publicar el catálogo de GalaRent, recibir solicitudes de renta de clientes y administrar el ciclo de renta desde un panel protegido.

---

# 5. Objetivos específicos

- Mostrar prendas y accesorios disponibles en un catálogo público.
- Permitir búsquedas y filtros sencillos.
- Mostrar información detallada de cada prenda.
- Permitir que un cliente envíe una solicitud sin crear cuenta.
- Registrar o reutilizar los datos del cliente.
- Permitir al administrador revisar solicitudes.
- Confirmar solicitudes y convertirlas en rentas.
- Controlar las fechas de entrega y devolución.
- Evitar rentas incompatibles de la misma pieza.
- Registrar pagos, anticipos y depósitos.
- Registrar entrega y devolución de prendas.
- Registrar daños, retrasos o penalizaciones.
- Mantener estados claros de prendas y rentas.
- Conservar historial mediante baja lógica.
- Mostrar un resumen administrativo sencillo.

---

# 6. Alcance del MVP

El MVP es la primera versión funcional que debe completarse antes de agregar mejoras.

## 6.1 Parte del cliente

Debe incluir:

- Página de inicio.
- Catálogo público.
- Filtros básicos.
- Vista de detalle de una prenda.
- Consulta o validación de disponibilidad por fechas.
- Formulario de solicitud de renta.
- Pantalla de confirmación de solicitud.
- Navegación adaptable a computadora y celular.

## 6.2 Parte administrativa

Debe incluir:

- Inicio de sesión.
- Cierre de sesión.
- Pantalla de resumen administrativo.
- Gestión de solicitudes.
- Gestión de clientes.
- Gestión de categorías.
- Gestión de prendas.
- Gestión de rentas.
- Registro de pagos y depósitos.
- Registro de entregas.
- Registro de devoluciones.
- Registro de penalizaciones.
- Consulta de estados y próximos movimientos.

## 6.3 Backend

Debe incluir:

- Autenticación del administrador.
- Validación de permisos.
- Endpoints para catálogo público.
- Endpoint para solicitudes públicas.
- Endpoints administrativos.
- Validaciones de datos.
- Lógica de disponibilidad.
- Lógica de rentas.
- Lógica de estados.
- Conexión segura con MySQL/MariaDB.
- Manejo comprensible de errores.

---

# 7. Funciones fuera del alcance

No se implementarán inicialmente:

- Cuenta de cliente.
- Login de cliente.
- Pagos reales con tarjeta.
- Pasarela de pago.
- Facturación fiscal.
- WhatsApp automático.
- Correos automáticos.
- SMS.
- Aplicación móvil.
- Geolocalización.
- Varias sucursales.
- Firma electrónica.
- Contratos digitales complejos.
- Inteligencia artificial dentro del sitio.
- Cupones avanzados.
- Programa de puntos.
- Exportaciones complejas.
- Contabilidad completa.
- Nómina.
- Proveedores.
- Microservicios.
- Panel de empleado separado.

Estas funciones solo podrán considerarse después de completar y probar el MVP.

---

# 8. Usuarios y permisos

## 8.1 Cliente

El cliente es un visitante público.

Puede:

- Consultar el inicio.
- Consultar el catálogo.
- Filtrar prendas.
- Ver detalles.
- Seleccionar fechas.
- Enviar una solicitud.
- Proporcionar sus datos de contacto.

No puede:

- Entrar al panel administrativo.
- Administrar prendas.
- Consultar otros clientes.
- Confirmar rentas.
- Cambiar estados.
- Registrar pagos.
- Consultar reportes internos.

## 8.2 Administrador

Es el único usuario autenticado de la primera versión.

Puede:

- Iniciar y cerrar sesión.
- Consultar solicitudes.
- Confirmar o cancelar solicitudes.
- Registrar y editar clientes.
- Administrar categorías.
- Administrar tallas, colores y tipos de evento si se habilita.
- Registrar y editar prendas.
- Cargar o asociar fotografías.
- Cambiar el estado de las prendas.
- Crear y modificar rentas.
- Agregar o retirar prendas antes de confirmar.
- Registrar pagos y depósitos.
- Registrar entregas.
- Registrar devoluciones.
- Registrar penalizaciones.
- Registrar mantenimiento.
- Consultar el resumen administrativo.
- Consultar rentas, saldos y estados.

## 8.3 Matriz de permisos

| Función | Cliente | Administrador |
|---|:---:|:---:|
| Ver inicio | Sí | Sí |
| Consultar catálogo | Sí | Sí |
| Filtrar prendas | Sí | Sí |
| Ver detalles | Sí | Sí |
| Enviar solicitud | Sí | Sí |
| Iniciar sesión administrativo | No | Sí |
| Consultar todas las solicitudes | No | Sí |
| Administrar clientes | No | Sí |
| Administrar categorías | No | Sí |
| Administrar prendas | No | Sí |
| Confirmar rentas | No | Sí |
| Registrar pagos | No | Sí |
| Registrar entrega | No | Sí |
| Registrar devolución | No | Sí |
| Registrar penalizaciones | No | Sí |
| Consultar reportes internos | No | Sí |

---

# 9. Experiencia del cliente

## 9.1 Página de inicio

Debe presentar:

- Nombre y propósito de GalaRent.
- Imagen o sección visual principal.
- Botón para consultar catálogo.
- Categorías destacadas.
- Explicación breve del proceso.
- Acceso discreto al inicio de sesión administrativo.

## 9.2 Catálogo

Cada tarjeta debe mostrar como mínimo:

- Fotografía principal.
- Nombre.
- Categoría.
- Talla.
- Color.
- Precio de renta.
- Estado público de disponibilidad.
- Botón para ver detalles.

Los filtros mínimos serán:

- Categoría.
- Talla.
- Color.
- Tipo de evento.
- Rango o selección de fechas, si se implementa en esta vista.

El cliente nunca debe ver:

- Ubicación interna.
- Valor de reposición.
- Notas administrativas.
- Historial de mantenimiento.
- Datos de otros clientes.
- Información sensible.

## 9.3 Detalle de prenda

Debe mostrar:

- Fotografías.
- Nombre.
- Descripción.
- Categoría.
- Talla.
- Color.
- Tipo de evento recomendado.
- Precio.
- Formulario o botón para solicitar renta.
- Campos de fecha necesarios.

## 9.4 Solicitud de renta

El formulario debe solicitar:

- Nombres.
- Apellidos.
- Teléfono.
- Correo.
- Prenda seleccionada.
- Tipo de evento.
- Fecha del evento.
- Fecha de inicio o entrega deseada.
- Fecha de devolución deseada.
- Observaciones opcionales.
- Aceptación de que la solicitud no representa confirmación automática.

## 9.5 Confirmación de solicitud

Después del envío debe mostrarse:

- Mensaje de recepción.
- Folio de solicitud.
- Resumen de la prenda.
- Fechas seleccionadas.
- Aviso de que el administrador revisará disponibilidad.
- Aviso de que la solicitud todavía no es una renta confirmada.

---

# 10. Experiencia administrativa

## 10.1 Inicio de sesión

Campos:

- Nombre de usuario o correo.
- Contraseña.

Reglas:

- No revelar si el usuario existe.
- Mostrar mensaje general ante credenciales inválidas.
- Rechazar usuarios inactivos.
- Crear sesión segura.
- Permitir cerrar sesión.
- No guardar la contraseña en texto plano.

## 10.2 Resumen administrativo

El resumen debe ser sencillo.

Puede mostrar:

- Solicitudes pendientes.
- Rentas confirmadas.
- Rentas entregadas.
- Devoluciones próximas.
- Rentas retrasadas.
- Prendas disponibles.
- Prendas rentadas.
- Prendas en limpieza o reparación.
- Saldos pendientes.

No es obligatorio incluir gráficas avanzadas.

## 10.3 Solicitudes

El administrador podrá:

- Consultar solicitudes.
- Filtrar por estado y fecha.
- Abrir detalle.
- Revisar los datos del cliente.
- Revisar la prenda.
- Revisar las fechas.
- Confirmar disponibilidad.
- Convertir la solicitud en renta.
- Rechazar o cancelar con motivo.

## 10.4 Clientes

El administrador podrá:

- Registrar.
- Consultar.
- Buscar.
- Editar.
- Desactivar.
- Consultar historial de rentas.

## 10.5 Categorías y catálogos

El administrador podrá administrar:

- Categorías.
- Tallas.
- Colores.
- Tipos de evento.
- Métodos de pago, si la interfaz se incluye.

Para ahorrar tiempo, algunos catálogos pueden cargarse desde datos semilla y no requerir CRUD completo en el MVP.

## 10.6 Prendas

El administrador podrá:

- Registrar.
- Editar.
- Consultar.
- Filtrar.
- Desactivar.
- Cambiar estado.
- Asociar categoría.
- Asociar talla.
- Asociar color.
- Asociar tipo de evento.
- Registrar precio.
- Registrar valor de reposición opcional.
- Asociar fotografías.

## 10.7 Rentas

El administrador podrá:

- Crear una renta.
- Seleccionar cliente.
- Agregar una o varias prendas.
- Definir fechas.
- Consultar disponibilidad.
- Confirmar.
- Entregar.
- Registrar devoluciones por pieza.
- Cancelar cuando el estado lo permita.
- Cerrar cuando no existan pendientes.

## 10.8 Pagos

El administrador podrá registrar:

- Anticipo.
- Abono.
- Liquidación.
- Depósito.
- Devolución de depósito.

Los movimientos cancelados no se borrarán.

## 10.9 Penalizaciones

El administrador podrá registrar:

- Retraso.
- Mancha.
- Daño.
- Rotura.
- Pérdida.
- Faltante.
- Otro motivo.

## 10.10 Mantenimiento

Puede usarse para:

- Limpieza.
- Reparación.
- Inspección.
- Ajuste.

Esta función puede ser secundaria. Si el tiempo es insuficiente, se mantendrá la tabla y solo se manejará el estado de la prenda.

---

# 11. Estados principales

## 11.1 Estado de la solicitud

Para la solicitud pública se recomienda manejar:

- `pendiente`
- `confirmada`
- `convertida`
- `vencida`
- `cancelada`

Una solicitud recién enviada queda `pendiente`.

## 11.2 Estado de la prenda

- `disponible`
- `reservada`
- `rentada`
- `limpieza`
- `reparacion`
- `no_disponible`

## 11.3 Estado de la renta

- `pendiente`
- `confirmada`
- `entregada`
- `devuelta`
- `retrasada`
- `cerrada`
- `cancelada`

## 11.4 Estado financiero

- `pendiente`
- `parcial`
- `liquidado`
- `cancelado`

## 11.5 Estado del depósito

- `no_requerido`
- `pendiente`
- `recibido`
- `devuelto_completo`
- `devuelto_parcial`
- `retenido`

---

# 12. Reglas de negocio

## 12.1 Reglas de cliente y solicitud

- RN-01. El cliente no necesita una cuenta.
- RN-02. La solicitud debe contener datos de contacto válidos.
- RN-03. Una solicitud no representa una renta confirmada.
- RN-04. El sistema debe generar un folio único.
- RN-05. La fecha de inicio no puede ser posterior a la fecha de devolución.
- RN-06. La prenda debe estar activa.
- RN-07. El backend debe revisar posibles cruces de fechas.
- RN-08. El administrador debe confirmar la solicitud antes de convertirla en renta.
- RN-09. Las solicitudes canceladas no se eliminan físicamente.

## 12.2 Reglas de prendas

- RN-10. Cada prenda representa una pieza física individual.
- RN-11. Cada prenda debe tener código único.
- RN-12. Cada prenda debe pertenecer a una categoría activa.
- RN-13. Una prenda inactiva no aparece en el catálogo público.
- RN-14. Una prenda en limpieza, reparación o no disponible no puede confirmarse para renta.
- RN-15. El precio no puede ser negativo.
- RN-16. Las prendas con historial se desactivan; no se eliminan.

## 12.3 Reglas de disponibilidad

- RN-17. Una pieza no puede formar parte de dos rentas vigentes con periodos traslapados.
- RN-18. La disponibilidad se valida al mostrar opciones y nuevamente al confirmar.
- RN-19. La revisión final debe realizarse en el backend.
- RN-20. El estado físico actual y las fechas futuras deben considerarse por separado.
- RN-21. Una prenda puede estar disponible hoy y no estarlo para las fechas solicitadas.

## 12.4 Reglas de rentas

- RN-22. Una renta pertenece a un cliente.
- RN-23. Una renta es administrada por el usuario administrador.
- RN-24. Una renta necesita al menos una prenda para confirmarse.
- RN-25. Una prenda no puede repetirse dentro de la misma renta.
- RN-26. El precio se copia al detalle para conservar el precio histórico.
- RN-27. Solo las rentas pendientes pueden editarse libremente.
- RN-28. Una renta confirmada puede entregarse.
- RN-29. Una renta entregada no se cancela; debe resolverse con devolución.
- RN-30. La devolución se registra por pieza.
- RN-31. La renta solo se cierra sin piezas, saldo ni depósito pendientes.

## 12.5 Reglas de pagos

- RN-32. Todo movimiento debe tener importe positivo.
- RN-33. El depósito no se considera ingreso de renta.
- RN-34. Anticipos, abonos y liquidaciones disminuyen el saldo.
- RN-35. Los movimientos cancelados permanecen en historial.
- RN-36. El backend debe calcular el saldo.
- RN-37. El importe no debe confiarse al frontend sin verificación.

## 12.6 Reglas de devolución

- RN-38. Una prenda devuelta normalmente pasa a limpieza.
- RN-39. Una prenda dañada pasa a reparación.
- RN-40. Una penalización no se crea automáticamente sin confirmación del administrador.
- RN-41. La renta pasa a devuelta cuando todas las piezas fueron devueltas o resueltas.
- RN-42. El depósito debe resolverse antes del cierre.

## 12.7 Reglas de seguridad

- RN-43. El cliente no puede ejecutar endpoints administrativos.
- RN-44. Ocultar botones no reemplaza la autorización del backend.
- RN-45. Las contraseñas se guardan con hash seguro.
- RN-46. Las consultas deben usar parámetros o el mecanismo seguro del framework.
- RN-47. Las credenciales no se guardan en el repositorio.
- RN-48. Los errores no deben mostrar contraseñas, consultas SQL ni detalles internos.

---

# 13. Requerimientos funcionales

## 13.1 Parte pública

### RF-PUB-01. Consultar inicio
El visitante puede abrir la página principal y navegar al catálogo.

### RF-PUB-02. Consultar catálogo
El visitante puede ver prendas activas destinadas al catálogo público.

### RF-PUB-03. Filtrar catálogo
El visitante puede filtrar por categoría, talla, color o tipo de evento.

### RF-PUB-04. Consultar detalle
El visitante puede ver la ficha pública de una prenda.

### RF-PUB-05. Consultar fechas
El visitante puede indicar fechas de inicio y devolución.

### RF-PUB-06. Enviar solicitud
El visitante puede proporcionar sus datos y enviar una solicitud.

### RF-PUB-07. Recibir folio
El sistema muestra un folio y un resumen después del envío.

## 13.2 Autenticación administrativa

### RF-AUT-01. Iniciar sesión
El administrador accede con credenciales válidas.

### RF-AUT-02. Cerrar sesión
El administrador puede cerrar la sesión.

### RF-AUT-03. Proteger rutas
Las rutas administrativas requieren sesión válida.

## 13.3 Solicitudes

### RF-SOL-01. Listar solicitudes
El administrador consulta solicitudes públicas.

### RF-SOL-02. Ver solicitud
El administrador consulta datos, prenda y fechas.

### RF-SOL-03. Confirmar disponibilidad
El sistema vuelve a validar la pieza y el periodo.

### RF-SOL-04. Convertir en renta
Una solicitud válida puede convertirse en renta.

### RF-SOL-05. Cancelar solicitud
El administrador registra el motivo.

## 13.4 Clientes

### RF-CLI-01. Registrar cliente
El sistema registra al cliente al recibir o confirmar una solicitud.

### RF-CLI-02. Buscar clientes
El administrador busca por nombre, teléfono o correo.

### RF-CLI-03. Editar cliente
El administrador actualiza datos.

### RF-CLI-04. Desactivar cliente
El historial se conserva.

### RF-CLI-05. Consultar historial
El administrador consulta rentas asociadas.

## 13.5 Prendas

### RF-PRE-01. Registrar prenda
El administrador registra una pieza con código único.

### RF-PRE-02. Editar prenda
El administrador actualiza datos válidos.

### RF-PRE-03. Desactivar prenda
La pieza deja de usarse sin perder historial.

### RF-PRE-04. Cambiar estado
El administrador cambia el estado operativo.

### RF-PRE-05. Consultar disponibilidad
El sistema revisa estado y traslapes.

### RF-PRE-06. Administrar fotografías
El administrador registra o cambia fotografías.

## 13.6 Rentas

### RF-REN-01. Crear renta
El administrador crea una renta pendiente.

### RF-REN-02. Agregar prendas
La renta puede contener una o varias piezas.

### RF-REN-03. Calcular total
El backend calcula subtotal, descuento y total.

### RF-REN-04. Confirmar renta
Se revalida disponibilidad.

### RF-REN-05. Registrar entrega
La renta y las piezas actualizan su estado.

### RF-REN-06. Registrar devolución
Cada detalle conserva fecha y condición.

### RF-REN-07. Identificar retrasos
El sistema muestra rentas vencidas.

### RF-REN-08. Cerrar renta
Solo se cierra sin pendientes.

## 13.7 Pagos

### RF-PAG-01. Registrar pago
El administrador registra anticipo, abono o liquidación.

### RF-PAG-02. Registrar depósito
Se mantiene separado del costo de renta.

### RF-PAG-03. Devolver depósito
Puede devolverse total o parcialmente.

### RF-PAG-04. Consultar movimientos
Se muestra el historial.

### RF-PAG-05. Calcular saldo
El backend calcula el saldo exigible.

## 13.8 Penalizaciones

### RF-PEN-01. Registrar penalización
Se registra tipo, descripción e importe.

### RF-PEN-02. Asociar pieza
La penalización puede relacionarse con un detalle.

### RF-PEN-03. Actualizar saldo
Una penalización vigente incrementa el saldo.

## 13.9 Resumen administrativo

### RF-RES-01. Mostrar solicitudes pendientes
Debe mostrar cantidad y acceso al listado.

### RF-RES-02. Mostrar rentas activas
Debe mostrar rentas confirmadas, entregadas o retrasadas.

### RF-RES-03. Mostrar estados de prendas
Debe mostrar disponibles, rentadas y fuera de servicio.

### RF-RES-04. Mostrar próximos movimientos
Debe mostrar entregas y devoluciones próximas.

---

# 14. Requerimientos no funcionales

## Seguridad

- RNF-SEG-01. Las contraseñas deben almacenarse con hash.
- RNF-SEG-02. La autorización se valida en backend.
- RNF-SEG-03. Las consultas deben ser parametrizadas.
- RNF-SEG-04. Las credenciales se configuran mediante variables de entorno.
- RNF-SEG-05. Los errores no exponen información técnica sensible.

## Usabilidad

- RNF-USA-01. Las pantallas deben usar etiquetas claras.
- RNF-USA-02. La navegación debe ser consistente.
- RNF-USA-03. Las acciones importantes deben mostrar confirmación.
- RNF-USA-04. Los errores de formularios deben ser comprensibles.
- RNF-USA-05. La aplicación debe funcionar en computadora y celular.

## Arquitectura

- RNF-ARQ-01. El frontend público y el administrativo estarán separados.
- RNF-ARQ-02. Ambos usarán un backend compartido.
- RNF-ARQ-03. El backend concentrará la lógica de negocio.
- RNF-ARQ-04. No se duplicará lógica importante en los frontends.
- RNF-ARQ-05. No se usarán microservicios.

## Base de datos

- RNF-BD-01. Se usará MySQL/MariaDB.
- RNF-BD-02. Se respetarán PK, FK, índices y restricciones existentes.
- RNF-BD-03. Las operaciones críticas usarán transacciones.
- RNF-BD-04. Los registros con historial usarán baja lógica.
- RNF-BD-05. Los importes usarán dos decimales.

## Mantenimiento

- RNF-MAN-01. El código debe tener nombres consistentes.
- RNF-MAN-02. No se instalarán dependencias innecesarias.
- RNF-MAN-03. Este documento debe actualizarse conforme avance el proyecto.
- RNF-MAN-04. Cada módulo debe probarse antes de continuar.

---

# 15. Arquitectura acordada

```text
GalaRent/
├── frontend-cliente/
├── frontend-admin/
├── backend/
├── database/
│   └── galarent_schema_v2.sql
├── docs/
│   └── ESPECIFICACION_GALARENT.md
├── .env.example
├── .gitignore
└── README.md
```

## 15.1 Frontend cliente

Responsabilidades:

- Interfaz pública.
- Catálogo.
- Filtros.
- Detalle.
- Formulario.
- Mensajes de validación.
- Consumo de endpoints públicos.

No debe:

- Conectarse directamente a MySQL.
- Contener credenciales.
- Ejecutar lógica administrativa.
- Decidir por sí solo la disponibilidad final.

## 15.2 Frontend administrativo

Responsabilidades:

- Login.
- Gestión de solicitudes.
- Gestión de clientes.
- Gestión de prendas.
- Rentas.
- Pagos.
- Entregas.
- Devoluciones.
- Penalizaciones.
- Resumen.

No debe:

- Conectarse directamente a MySQL.
- Confiar solamente en validaciones visuales.
- Contener secretos.

## 15.3 Backend compartido

Responsabilidades:

- Autenticación.
- Autorización.
- Validación.
- Disponibilidad.
- Acceso a base de datos.
- Reglas de renta.
- Cálculos.
- Transacciones.
- Errores.
- Endpoints públicos y administrativos.

## 15.4 Base de datos

Responsabilidades:

- Persistencia.
- Relaciones.
- Integridad.
- Historial.
- Estados.
- Índices.
- Datos semilla.

---

# 16. Comunicación entre capas

La conexión correcta es:

```text
Frontend → Backend → MySQL
```

Nunca:

```text
Frontend → MySQL
```

Ejemplo del catálogo:

1. El frontend público solicita las prendas.
2. El backend recibe la solicitud.
3. El backend consulta MySQL.
4. MySQL devuelve datos.
5. El backend elimina campos privados.
6. El frontend muestra el catálogo.

Ejemplo de una solicitud:

1. El cliente llena el formulario.
2. El frontend valida campos básicos.
3. El backend vuelve a validar.
4. El backend revisa la prenda y las fechas.
5. El backend registra o reutiliza el cliente.
6. El backend crea la solicitud.
7. El backend devuelve el folio.
8. El frontend muestra confirmación.

---

# 17. Base de datos existente

El archivo actual crea la base `galarent` y contiene 16 tablas:

1. `roles`
2. `usuarios`
3. `clientes`
4. `categorias_prendas`
5. `tallas`
6. `colores`
7. `tipos_evento`
8. `metodos_pago`
9. `prendas`
10. `fotos_prendas`
11. `rentas`
12. `reservaciones`
13. `detalle_rentas`
14. `pagos`
15. `penalizaciones`
16. `mantenimientos_prendas`

## 17.1 Tablas principales del MVP

Las tablas indispensables son:

- `usuarios`
- `clientes`
- `categorias_prendas`
- `tallas`
- `colores`
- `tipos_evento`
- `prendas`
- `fotos_prendas`
- `reservaciones`
- `rentas`
- `detalle_rentas`
- `pagos`

## 17.2 Tablas secundarias

- `penalizaciones`
- `mantenimientos_prendas`
- `metodos_pago`

No es necesario crear primero todas sus pantallas.

## 17.3 Evaluación del SQL

La base está bien organizada porque:

- Usa InnoDB.
- Usa claves primarias.
- Usa claves foráneas.
- Incluye índices.
- Maneja códigos y folios únicos.
- Separa rentas y detalles.
- Separa pagos y depósitos mediante tipos.
- Incluye estados claros.
- Incluye datos semilla ficticios.
- Incluye fotografías.
- Incluye reservaciones.
- Incluye mantenimiento.

---

# 18. Ajustes necesarios en el SQL

El SQL actual fue diseñado para administrador y empleado. El alcance nuevo solo tendrá administrador y cliente público.

## 18.1 Eliminar el rol Empleado

En los datos semilla existen:

```text
Administrador
Empleado
```

Para el alcance final debe quedar únicamente:

```text
Administrador
```

## 18.2 Eliminar el usuario de demostración Empleado

Debe eliminarse:

```text
empleado_demo
```

## 18.3 Actualizar referencias de datos semilla

Las rentas, reservaciones, pagos, penalizaciones y mantenimientos de ejemplo actualmente usan el usuario empleado.

Deben asociarse al administrador.

## 18.4 Permitir solicitudes públicas

La tabla `reservaciones` actualmente requiere:

```text
id_usuario INT NOT NULL
```

Esto no coincide con la solicitud pública, porque el cliente no inicia sesión y todavía no hay un administrador asignado al momento de enviar el formulario.

La solución recomendada es:

```text
id_usuario INT NULL
```

Interpretación:

- `NULL`: solicitud pública todavía no atendida.
- Un ID de administrador: solicitud revisada o administrada.

La llave foránea puede mantenerse.

## 18.5 Identificar solicitudes públicas

La tabla `reservaciones` puede usarse como módulo de solicitudes públicas.

No es necesario crear otra tabla.

El estado inicial será:

```text
pendiente
```

## 18.6 Relación cliente-solicitud

El backend debe:

1. Buscar si existe un cliente con el correo o teléfono.
2. Reutilizarlo cuando corresponda.
3. Crear uno nuevo si no existe.
4. Crear la reservación.
5. No duplicar datos innecesariamente.

## 18.7 Ajuste opcional de nombre

Aunque la tabla se llama `reservaciones`, en la interfaz pública se mostrará como:

```text
Solicitud de renta
```

No es obligatorio renombrar la tabla, porque hacerlo aumentaría el trabajo.

---

# 19. Endpoints conceptuales

Las rutas exactas dependerán de la tecnología elegida.

## 19.1 Públicos

```text
GET  /api/publico/categorias
GET  /api/publico/prendas
GET  /api/publico/prendas/{id}
GET  /api/publico/prendas/{id}/disponibilidad
POST /api/publico/solicitudes
```

## 19.2 Autenticación

```text
POST /api/auth/login
POST /api/auth/logout
GET  /api/auth/sesion
```

## 19.3 Solicitudes administrativas

```text
GET   /api/admin/solicitudes
GET   /api/admin/solicitudes/{id}
PATCH /api/admin/solicitudes/{id}/confirmar
PATCH /api/admin/solicitudes/{id}/cancelar
POST  /api/admin/solicitudes/{id}/convertir-renta
```

## 19.4 Clientes

```text
GET    /api/admin/clientes
GET    /api/admin/clientes/{id}
POST   /api/admin/clientes
PUT    /api/admin/clientes/{id}
PATCH  /api/admin/clientes/{id}/estado
```

## 19.5 Prendas

```text
GET    /api/admin/prendas
GET    /api/admin/prendas/{id}
POST   /api/admin/prendas
PUT    /api/admin/prendas/{id}
PATCH  /api/admin/prendas/{id}/estado
```

## 19.6 Rentas

```text
GET   /api/admin/rentas
GET   /api/admin/rentas/{id}
POST  /api/admin/rentas
POST  /api/admin/rentas/{id}/detalles
PATCH /api/admin/rentas/{id}/confirmar
PATCH /api/admin/rentas/{id}/entregar
PATCH /api/admin/rentas/{id}/devolver
PATCH /api/admin/rentas/{id}/cerrar
```

## 19.7 Pagos

```text
GET  /api/admin/rentas/{id}/pagos
POST /api/admin/rentas/{id}/pagos
```

Estas rutas son una propuesta inicial y no deben implementarse todas al mismo tiempo.

---

# 20. Orden de desarrollo

El proyecto se desarrollará por fases, sin saltar pasos.

## Paso 1. Consolidar documentación

- Mantener este archivo.
- Incorporar decisiones.
- No crear documentos repetidos.

## Paso 2. Ajustar y validar SQL

- Eliminar empleado.
- Ajustar datos semilla.
- Permitir solicitudes públicas.
- Ejecutar el script desde cero.
- Confirmar las 16 tablas.

## Paso 3. Elegir tecnologías

Se decidirá:

- Tecnología del frontend cliente.
- Tecnología del frontend admin.
- Tecnología del backend.
- Librería de conexión a MySQL.
- Método de autenticación.

No se iniciará código importante antes de confirmar esto.

## Paso 4. Crear estructura del proyecto

Crear:

```text
frontend-cliente/
frontend-admin/
backend/
database/
docs/
```

## Paso 5. Preparar Git y GitHub

- Comprobar Git.
- Crear `.gitignore`.
- Excluir `.env`.
- Excluir dependencias y archivos generados.
- Crear repositorio.
- Hacer commit inicial.
- Subir a GitHub.

## Paso 6. Conectar backend y base de datos

- Configurar variables de entorno.
- Conectar MySQL.
- Crear endpoint de salud.
- Confirmar respuesta.
- Probar error de conexión.

## Paso 7. Crear prueba completa mínima

Flujo:

```text
Frontend cliente → Backend → MySQL
```

Mostrar una lista sencilla de prendas reales.

## Paso 8. Módulo de catálogo público

- Listado.
- Detalle.
- Filtros.
- Fotografías.
- Campos públicos.

## Paso 9. Módulo de solicitud pública

- Formulario.
- Validación.
- Registro de cliente.
- Registro de reservación.
- Folio.
- Confirmación.

## Paso 10. Login administrativo

- Usuario administrador.
- Hash.
- Sesión.
- Protección.

## Paso 11. Gestión de solicitudes

- Listado.
- Detalle.
- Confirmación.
- Cancelación.
- Conversión en renta.

## Paso 12. Gestión de prendas

- Alta.
- Consulta.
- Edición.
- Estado.
- Baja lógica.
- Fotografías.

## Paso 13. Gestión de clientes

- Consulta.
- Búsqueda.
- Edición.
- Historial.

## Paso 14. Rentas

- Creación.
- Detalles.
- Disponibilidad.
- Confirmación.
- Totales.

## Paso 15. Entrega y devolución

- Entrega.
- Estado de prenda.
- Devolución por pieza.
- Limpieza o reparación.

## Paso 16. Pagos y penalizaciones

- Anticipo.
- Abono.
- Liquidación.
- Depósito.
- Penalización.

## Paso 17. Resumen administrativo

- Tarjetas.
- Próximas entregas.
- Próximas devoluciones.
- Retrasos.
- Estados.

## Paso 18. Pruebas y entrega

- Probar recorrido completo.
- Corregir errores.
- Preparar README.
- Capturas.
- Video.
- Explicación.

---

# 21. Prioridad real de implementación

Para ahorrar tiempo, el recorrido mínimo obligatorio será:

```text
Cliente consulta catálogo
        ↓
Cliente envía solicitud
        ↓
Administrador inicia sesión
        ↓
Administrador consulta solicitud
        ↓
Administrador confirma y crea renta
        ↓
Administrador registra entrega
        ↓
Administrador registra devolución
```

Después se agregan:

- Pagos.
- Depósitos.
- Penalizaciones.
- Mantenimiento.
- Resumen.

---

# 22. Criterios de aceptación

La primera versión se considerará funcional cuando:

- CA-01. El catálogo carga datos reales desde MySQL.
- CA-02. El cliente puede ver una prenda.
- CA-03. El cliente puede enviar una solicitud sin cuenta.
- CA-04. La solicitud genera un folio.
- CA-05. El administrador puede iniciar sesión.
- CA-06. El cliente no puede entrar al panel.
- CA-07. El administrador consulta solicitudes.
- CA-08. La solicitud puede convertirse en renta.
- CA-09. No se confirma una prenda con conflicto de fechas.
- CA-10. El administrador puede registrar y editar prendas.
- CA-11. El administrador puede consultar clientes.
- CA-12. Una renta conserva sus detalles.
- CA-13. La entrega cambia estados correctamente.
- CA-14. La devolución cambia estados correctamente.
- CA-15. Los datos inválidos producen mensajes claros.
- CA-16. No existen credenciales reales en GitHub.
- CA-17. El sistema funciona en computadora.
- CA-18. La parte pública funciona de forma aceptable en celular.
- CA-19. La base puede reconstruirse con el SQL.
- CA-20. El proyecto incluye instrucciones de ejecución.

---

# 23. Pruebas mínimas

## Prueba 1. Catálogo

- Iniciar MySQL.
- Iniciar backend.
- Iniciar frontend público.
- Abrir catálogo.

Resultado:

- Se muestran prendas activas desde MySQL.

## Prueba 2. Solicitud válida

- Abrir una prenda.
- Seleccionar fechas válidas.
- Capturar datos.
- Enviar.

Resultado:

- Se crea cliente o se reutiliza.
- Se crea reservación pendiente.
- Se muestra folio.

## Prueba 3. Fechas inválidas

- Elegir fecha de inicio posterior a devolución.

Resultado:

- No se guarda.
- Se muestra mensaje.

## Prueba 4. Login incorrecto

- Capturar contraseña incorrecta.

Resultado:

- Se rechaza sin mostrar datos sensibles.

## Prueba 5. Acceso sin sesión

- Abrir una ruta administrativa directamente.

Resultado:

- Se rechaza o redirige a login.

## Prueba 6. Doble reserva

- Intentar confirmar la misma prenda en periodos traslapados.

Resultado:

- El backend rechaza el conflicto.

## Prueba 7. Entrega

- Confirmar renta.
- Registrar entrega.

Resultado:

- Renta: `entregada`.
- Prenda: `rentada`.

## Prueba 8. Devolución sin daño

- Registrar devolución.

Resultado:

- Detalle: `devuelto`.
- Prenda: `limpieza`.

## Prueba 9. Devolución con daño

Resultado:

- Detalle: `con_incidencia`.
- Prenda: `reparacion`.
- Se puede registrar penalización.

---

# 24. Reglas para trabajar con Codex

Codex debe leer este archivo antes de cada módulo importante.

## Prompt base

```text
Lee primero:

- docs/ESPECIFICACION_GALARENT.md

Consulta también el SQL cuando la tarea involucre tablas, relaciones,
consultas o conexión con la base de datos.

Proyecto: GalaRent.
Módulo actual: [ESCRIBIR MÓDULO].
Tarea específica: [ESCRIBIR UNA SOLA TAREA].

Antes de modificar código:

1. Revisa la implementación existente.
2. Identifica únicamente los archivos relacionados.
3. Comprueba modelos, tablas, rutas y funciones existentes.
4. Propón un cambio pequeño y compatible.
5. Evita duplicar código.

Restricciones:

- No reconstruyas el proyecto.
- No cambies la arquitectura acordada.
- Mantén dos frontends y un backend compartido.
- No agregues un rol Empleado.
- El cliente no crea una cuenta.
- No modifiques módulos no relacionados.
- No elimines funciones que ya trabajan.
- No instales dependencias sin justificarlo.
- No incluyas secretos.
- Valida en backend.
- Usa consultas seguras.
- Respeta la base de datos existente.
- Realiza cambios localizados.
- No continúes con otro módulo.

Después de implementar:

1. Ejecuta compilación y pruebas disponibles.
2. Indica archivos modificados.
3. Resume cambios.
4. Proporciona comandos para probar.
5. Explica la prueba manual.
6. Indica resultado esperado.
7. Señala pendientes o riesgos.
```

## Reglas de ahorro de tokens

- Una tarea por mensaje.
- Leer solo archivos relacionados.
- No analizar carpetas generadas.
- No leer `node_modules`, `bin`, `obj`, `dist` o equivalentes.
- No pedir “termina toda la web”.
- No reescribir archivos completos sin necesidad.
- No generar documentación duplicada.
- No repetir contexto fuera de este archivo.
- Probar cada módulo antes de seguir.

---

# 25. Estado actual

## Completado

- Nombre y concepto del proyecto.
- Especificación inicial.
- Alcance simplificado.
- Decisión de dos partes.
- Cliente sin cuenta.
- Administrador como único usuario interno.
- Dos frontends.
- Backend compartido.
- Base de datos SQL creada.
- Revisión conceptual del SQL.
- Documento maestro consolidado.

## Próximo paso

1. Modificar el SQL para eliminar Empleado.
2. Permitir solicitudes públicas.
3. Ejecutarlo en una base limpia.
4. Confirmar que carga correctamente.

## Después

- Elegir tecnologías.
- Crear estructura.
- Preparar GitHub.
- Conectar backend con MySQL.
- Mostrar catálogo real.

---

# 26. Restricción de seguimiento

El desarrollo debe seguir el orden establecido en este documento.

No se debe saltar a módulos avanzados mientras la conexión inicial o el módulo anterior no funcionen.

Cuando exista una decisión nueva:

1. Se analiza.
2. Se registra en este archivo.
3. Se ajusta el plan.
4. Se continúa desde el punto correcto.

La prioridad es mantener el proyecto comprensible para una estudiante que está aprendiendo y necesita verificar cada paso.

---

# 27. Definición de terminado

GalaRent estará terminada para la entrega académica cuando:

- El cliente pueda consultar el catálogo y enviar una solicitud.
- El administrador pueda iniciar sesión.
- El administrador pueda revisar solicitudes.
- El administrador pueda administrar prendas y clientes.
- Una solicitud pueda convertirse en renta.
- Se puedan registrar entrega y devolución.
- La disponibilidad evite conflictos básicos.
- Los datos se almacenen en MySQL.
- Las rutas administrativas estén protegidas.
- El proyecto pueda iniciarse siguiendo el README.
- Existan datos ficticios para demostración.
- No existan credenciales sensibles en el repositorio.
- Se hayan preparado capturas y video.
