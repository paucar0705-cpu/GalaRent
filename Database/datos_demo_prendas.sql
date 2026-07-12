-- ============================================================================
-- GalaRent - Datos demo de prendas con imagen principal por URL
-- Uso: ejecutar despues de database/galarent_schema_corregido.sql.
-- No borra productos existentes y evita duplicar por codigo.
-- ============================================================================

USE galarent;
SET NAMES utf8mb4;

START TRANSACTION;

-- Vestidos de gala
INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de gala' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'S' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Vino' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Boda' LIMIT 1),
    'DEMO-VG-003', 'Vestido Gala Vino Imperial',
    'Vestido largo de gala con falda fluida y escote discreto.',
    'Demo Atelier', 'dama', 1450.00, 7600.00, 'disponible', 'Demo A3', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-VG-003');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de gala' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'M' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Dorado' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Cena formal' LIMIT 1),
    'DEMO-VG-004', 'Vestido Gala Dorado Luz',
    'Vestido formal con brillo sutil para cena o recepcion.',
    'Demo Atelier', 'dama', 1550.00, 8200.00, 'disponible', 'Demo A4', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-VG-004');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de gala' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'L' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Negro' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Graduación' LIMIT 1),
    'DEMO-VG-005', 'Vestido Gala Negro Brisa',
    'Vestido largo negro de linea limpia para graduacion.',
    'Demo Atelier', 'dama', 1300.00, 6900.00, 'limpieza', 'Demo L1', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-VG-005');

-- Vestidos de XV anos
INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de XV años' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'M' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Rosa' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'XV años' LIMIT 1),
    'DEMO-XV-002', 'Vestido XV Rosa Encanto',
    'Vestido amplio para quince anos con aplicaciones brillantes.',
    'Fiesta Demo', 'dama', 2950.00, 15800.00, 'disponible', 'Demo B2', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-XV-002');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de XV años' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'S' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Azul marino' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'XV años' LIMIT 1),
    'DEMO-XV-003', 'Vestido XV Azul Estrella',
    'Vestido de XV anos en azul marino con falda voluminosa.',
    'Fiesta Demo', 'dama', 3100.00, 16400.00, 'disponible', 'Demo B3', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-XV-003');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de XV años' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'L' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Blanco' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Sesión fotográfica' LIMIT 1),
    'DEMO-XV-004', 'Vestido XV Blanco Nube',
    'Vestido blanco para sesion fotografica o celebracion juvenil.',
    'Fiesta Demo', 'dama', 2850.00, 14900.00, 'reparacion', 'Demo R1', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-XV-004');

-- Vestidos cortos y de coctel
INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de cóctel' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'S' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Rojo' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Evento social' LIMIT 1),
    'DEMO-VC-002', 'Vestido Coctel Rojo Coral',
    'Vestido corto rojo para evento social o cena.',
    'Demo Atelier', 'dama', 780.00, 3900.00, 'disponible', 'Demo C2', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-VC-002');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Vestido de cóctel' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'M' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Verde esmeralda' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Graduación' LIMIT 1),
    'DEMO-VC-003', 'Vestido Coctel Esmeralda',
    'Vestido semiformal color esmeralda para graduacion.',
    'Demo Atelier', 'dama', 920.00, 4600.00, 'disponible', 'Demo C3', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-VC-003');

-- Trajes y smokings
INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Traje' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = '30' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Negro' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Evento empresarial' LIMIT 1),
    'DEMO-TR-003', 'Traje Negro Ejecutivo',
    'Traje negro de dos piezas para evento empresarial.',
    'Sastreria Demo', 'caballero', 1120.00, 7100.00, 'disponible', 'Demo T3', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-TR-003');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Traje' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = '34' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Azul marino' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Graduación' LIMIT 1),
    'DEMO-TR-004', 'Traje Marino Graduacion',
    'Traje azul marino ideal para graduacion o ceremonia formal.',
    'Sastreria Demo', 'caballero', 1180.00, 7400.00, 'disponible', 'Demo T4', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-TR-004');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Smoking' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = '32' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Negro' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Boda' LIMIT 1),
    'DEMO-SM-002', 'Smoking Negro Gala',
    'Smoking negro con solapa satinada para boda o etiqueta.',
    'Etiqueta Demo', 'caballero', 1650.00, 9100.00, 'disponible', 'Demo S2', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-SM-002');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Smoking' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = '36' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Blanco' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Cena formal' LIMIT 1),
    'DEMO-SM-003', 'Smoking Blanco Etiqueta',
    'Smoking blanco para cena formal o evento de etiqueta.',
    'Etiqueta Demo', 'caballero', 1720.00, 9600.00, 'disponible', 'Demo S3', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-SM-003');

-- Zapatos, bolsos y accesorios
INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Zapatos' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = '28' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Negro' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Boda' LIMIT 1),
    'DEMO-ZP-002', 'Zapatos Charol Negro',
    'Zapatos de charol negro para smoking o traje formal.',
    'Calzado Demo', 'caballero', 420.00, 2300.00, 'disponible', 'Demo Z2', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-ZP-002');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Zapatos' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = '34' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Dorado' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'XV años' LIMIT 1),
    'DEMO-ZP-003', 'Zapatillas Doradas Fiesta',
    'Zapatillas doradas para vestido de fiesta o XV anos.',
    'Calzado Demo', 'dama', 450.00, 2400.00, 'disponible', 'Demo Z3', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-ZP-003');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Bolso' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'No aplica' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Plateado' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Cena formal' LIMIT 1),
    'DEMO-BO-002', 'Bolso Plateado Noche',
    'Bolso pequeno plateado para cena formal o graduacion.',
    'Accesorios Demo', 'dama', 320.00, 1800.00, 'disponible', 'Demo BOL2', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-BO-002');

INSERT INTO prendas (
    id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
)
SELECT
    (SELECT id_categoria FROM categorias_prendas WHERE nombre = 'Accesorio' LIMIT 1),
    (SELECT id_talla FROM tallas WHERE nombre = 'No aplica' LIMIT 1),
    (SELECT id_color FROM colores WHERE nombre = 'Dorado' LIMIT 1),
    (SELECT id_tipo_evento FROM tipos_evento WHERE nombre = 'Boda' LIMIT 1),
    'DEMO-AC-002', 'Juego Collar Dorado',
    'Juego de collar y aretes dorados para evento formal.',
    'Accesorios Demo', 'dama', 280.00, 1500.00, 'disponible', 'Demo ACC2', 1
WHERE NOT EXISTS (SELECT 1 FROM prendas WHERE codigo = 'DEMO-AC-002');

-- Imagen principal por URL para cada prenda demo.
INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-VG-003'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-VG-004'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-VG-005'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-XV-002'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1550639525-c97d455acf70?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-XV-003'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1550639525-c97d455acf70?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-XV-004'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-VC-002'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1539008835657-9e8e9680c956?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-VC-003'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1539008835657-9e8e9680c956?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-TR-003'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1593032465175-481ac7f401a0?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-TR-004'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1593032465175-481ac7f401a0?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1555069519-127aadedf1ee?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-SM-002'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1555069519-127aadedf1ee?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-SM-003'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-ZP-002'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-ZP-003'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-BO-002'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&w=900&q=80');

INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
SELECT p.id_prenda, 'https://images.unsplash.com/photo-1506630448388-4e683c67ddb0?auto=format&fit=crop&w=900&q=80', p.nombre, 1, 1, 1
FROM prendas p
WHERE p.codigo = 'DEMO-AC-002'
  AND NOT EXISTS (SELECT 1 FROM fotos_prendas f WHERE f.ruta_archivo = 'https://images.unsplash.com/photo-1506630448388-4e683c67ddb0?auto=format&fit=crop&w=900&q=80');

COMMIT;

SELECT 'prendas_demo_agregadas_o_existentes' AS resultado, COUNT(*) AS total
FROM prendas
WHERE codigo LIKE 'DEMO-%';
