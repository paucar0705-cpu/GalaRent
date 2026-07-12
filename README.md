# GalaRent

GalaRent es un sistema web academico para una boutique simulada de renta de vestidos, trajes y accesorios para eventos sociales.

El proyecto separa dos areas principales:

- Cliente publico sin cuenta: puede consultar el sitio, ver el catalogo, revisar detalles de prendas y enviar solicitudes de renta.
- Administrador con acceso protegido: puede gestionar solicitudes, clientes, prendas, rentas y operaciones internas del negocio simulado.

Los datos usados son ficticios y el sistema esta pensado para demostracion academica local.

## Tecnologias utilizadas

- PHP
- HTML
- CSS
- JavaScript
- MySQL/MariaDB
- XAMPP
- PDO

## Arquitectura

La estructura del proyecto mantiene dos frontends y un backend compartido:

```text
GalaRent/
+-- frontend-cliente/      Sitio publico del cliente
+-- frontend-admin/        Panel administrativo protegido
+-- backend/               Endpoints y configuracion compartida
+-- database/              Scripts SQL de base de datos y datos demo
+-- docs/                  Especificacion maestra del proyecto
+-- README.md
```

El flujo general es:

```text
Frontend publico / administrativo -> Backend PHP -> MySQL/MariaDB
```

El frontend no se conecta directamente a la base de datos.

## Requisitos previos

- XAMPP instalado.
- Apache activo desde el panel de XAMPP.
- MySQL/MariaDB activo desde el panel de XAMPP.
- Navegador web.
- Opcional: DBeaver o phpMyAdmin para importar y revisar la base de datos.

## Instalacion local

1. Copiar la carpeta del proyecto en:

```text
C:\xampp\htdocs\GalaRent
```

2. Iniciar Apache y MySQL desde XAMPP.

3. Importar la base de datos principal:

```text
database/galarent_schema_corregido.sql
```

Este script crea la base `galarent`, sus tablas principales y datos semilla ficticios.

4. Si existe y se desea ampliar el catalogo de demostracion, importar tambien:

```text
database/datos_demo_prendas.sql
```

5. Verificar la conexion en:

```text
backend/config/database.php
```

El archivo usa PDO y puede leer variables de entorno:

- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

Si no existen variables de entorno, usa valores locales compatibles con XAMPP:

- Host: `localhost`
- Puerto: `3306`
- Base de datos: `galarent`
- Usuario: `root`
- Contrasena: vacia

Estos valores son solo para entorno local de practica.

## URLs principales

- Cliente: http://localhost/GalaRent/frontend-cliente/
- Catalogo: http://localhost/GalaRent/frontend-cliente/catalogo.php
- Administrador: http://localhost/GalaRent/frontend-admin/login.php

## Funcionalidades principales

### Parte publica

- Inicio.
- Catalogo con filtros.
- Detalle de prenda.
- Solicitud de renta.
- Confirmacion con folio.

### Parte administrativa

- Login.
- Solicitudes.
- Confirmar o cancelar solicitudes.
- Convertir solicitud en renta.
- Clientes.
- Prendas.
- Rentas.
- Pagos.
- Entregas.
- Devoluciones.
- Penalizaciones.
- Resumen administrativo.

## Usuario administrador

El proyecto no debe publicar contrasenas reales.

La contrasena del administrador debe configurarse localmente usando un hash seguro generado con PHP. Para generar un hash:

```powershell
C:\xampp\php\php.exe -r "echo password_hash('TU_CONTRASENA', PASSWORD_DEFAULT), PHP_EOL;"
```

Despues de generar el hash, debe colocarse en la columna `password_hash` del usuario administrador en la base de datos local.

No guardes la contrasena original en el repositorio ni en archivos del proyecto.

## Seguridad

- No subir credenciales reales al repositorio.
- No guardar contrasenas en texto plano.
- Usar hashes seguros para contrasenas.
- Usar variables de entorno o configuracion local cuando corresponda.
- Mantener protegidas las rutas administrativas.
- No exponer errores internos, consultas SQL ni informacion sensible al cliente.

## Base de datos

El script principal se encuentra en:

```text
database/galarent_schema_corregido.sql
```

La base se llama `galarent` y contiene tablas para:

- `usuarios` y `roles`: acceso administrativo.
- `clientes`: datos de contacto de clientes.
- `categorias_prendas`, `tallas`, `colores`, `tipos_evento`: catalogos de apoyo.
- `prendas`: piezas disponibles para renta.
- `fotos_prendas`: fotografias asociadas a prendas.
- `reservaciones`: solicitudes publicas de renta.
- `rentas` y `detalle_rentas`: control de rentas y prendas incluidas.
- `pagos`: movimientos de pago y depositos.
- `penalizaciones`: cargos por retrasos, danos u otras incidencias.
- `mantenimientos_prendas`: limpieza, reparacion o revision de prendas.

No se copia el SQL completo en este README para mantener la documentacion clara y evitar duplicacion.

## Estado del proyecto

GalaRent es un proyecto funcional para demostracion academica local.

Caracteristicas del alcance actual:

- Usa datos ficticios.
- No maneja pagos reales.
- No incluye pasarela de pago.
- No crea cuentas de cliente.
- El cliente publico envia solicitudes sin iniciar sesion.
- El administrador usa acceso protegido.

## Autoria academica

Completar antes de la entrega:

- Nombre del estudiante: Paola Cardeña Koyoc
- Grupo: 3A
- Materia: POO
- Docente: Canto

## Notas de uso

- Ejecutar el proyecto dentro de XAMPP.
- Mantener Apache y MySQL activos durante las pruebas.
- Importar primero `galarent_schema_corregido.sql`.
- Importar `datos_demo_prendas.sql` solo si se requieren mas prendas de demostracion.
- Revisar que `backend/config/database.php` coincida con la configuracion local.
