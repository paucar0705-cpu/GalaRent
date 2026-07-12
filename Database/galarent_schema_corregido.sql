-- ============================================================================
-- GalaRent - Esquema corregido compatible con MariaDB 10.4.32 / XAMPP
-- Alcance: cliente publico sin cuenta + un unico usuario interno Administrador.
-- Uso academico local. Este script reinicia por completo la base galarent.
-- No utiliza CHECK, triggers, procedimientos, eventos ni DDL dinamico.
-- ============================================================================

-- BLOQUE 1. REINICIO AUTORIZADO DE LA BASE LOCAL DE PRUEBA
DROP DATABASE IF EXISTS galarent;
CREATE DATABASE galarent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE galarent;

SET NAMES utf8mb4;

-- ============================================================================
-- BLOQUE 2. CATALOGOS, USUARIOS Y CLIENTES
-- ============================================================================

CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_roles_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    nombre_usuario VARCHAR(50) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    debe_cambiar_password TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuarios_nombre_usuario (nombre_usuario),
    UNIQUE KEY uq_usuarios_correo (correo),
    KEY idx_usuarios_id_rol (id_rol),
    KEY idx_usuarios_nombre (apellidos, nombres),
    CONSTRAINT fk_usuarios_roles
        FOREIGN KEY (id_rol) REFERENCES roles (id_rol)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(25) NOT NULL,
    correo VARCHAR(150) NULL,
    identificacion_referencia VARCHAR(100) NULL,
    direccion VARCHAR(255) NULL,
    notas TEXT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_clientes_identificacion (identificacion_referencia),
    KEY idx_clientes_nombre (apellidos, nombres),
    KEY idx_clientes_telefono (telefono),
    KEY idx_clientes_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categorias_prendas (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tallas (
    id_talla INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL,
    descripcion VARCHAR(100) NULL,
    orden_visual INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_tallas_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE colores (
    id_color INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    codigo_hex VARCHAR(7) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_colores_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tipos_evento (
    id_tipo_evento INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_tipos_evento_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE metodos_pago (
    id_metodo_pago INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255) NULL,
    requiere_referencia TINYINT(1) NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_metodos_pago_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOQUE 3. CATALOGO DE PRENDAS
-- Cada fila de prendas representa una pieza fisica individual.
-- ============================================================================

CREATE TABLE prendas (
    id_prenda INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    id_talla INT NULL,
    id_color INT NULL,
    id_tipo_evento INT NULL,
    codigo VARCHAR(50) NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    marca VARCHAR(100) NULL,
    publico_objetivo ENUM('dama', 'caballero', 'unisex', 'infantil', 'otro')
        NOT NULL DEFAULT 'unisex',
    precio_renta DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    valor_reposicion DECIMAL(10,2) NULL,
    estado ENUM(
        'disponible',
        'reservada',
        'rentada',
        'limpieza',
        'reparacion',
        'no_disponible'
    ) NOT NULL DEFAULT 'disponible',
    ubicacion VARCHAR(100) NULL,
    notas TEXT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_prendas_codigo (codigo),
    KEY idx_prendas_id_categoria (id_categoria),
    KEY idx_prendas_id_talla (id_talla),
    KEY idx_prendas_id_color (id_color),
    KEY idx_prendas_id_tipo_evento (id_tipo_evento),
    KEY idx_prendas_estado (estado),
    KEY idx_prendas_nombre (nombre),
    CONSTRAINT fk_prendas_categorias
        FOREIGN KEY (id_categoria) REFERENCES categorias_prendas (id_categoria)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prendas_tallas
        FOREIGN KEY (id_talla) REFERENCES tallas (id_talla)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prendas_colores
        FOREIGN KEY (id_color) REFERENCES colores (id_color)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prendas_tipos_evento
        FOREIGN KEY (id_tipo_evento) REFERENCES tipos_evento (id_tipo_evento)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fotos_prendas (
    id_foto INT AUTO_INCREMENT PRIMARY KEY,
    id_prenda INT NOT NULL,
    ruta_archivo VARCHAR(500) NOT NULL,
    texto_alternativo VARCHAR(255) NULL,
    es_principal TINYINT(1) NOT NULL DEFAULT 0,
    orden_visual INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_fotos_ruta (ruta_archivo),
    KEY idx_fotos_id_prenda (id_prenda),
    CONSTRAINT fk_fotos_prendas
        FOREIGN KEY (id_prenda) REFERENCES prendas (id_prenda)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOQUE 4. RENTAS Y RESERVACIONES
-- rentas se crea antes de reservaciones para permitir la FK id_renta_generada
-- sin ALTER TABLE ni sentencias preparadas.
-- ============================================================================

CREATE TABLE rentas (
    id_renta INT AUTO_INCREMENT PRIMARY KEY,
    folio VARCHAR(30) NOT NULL,
    id_cliente INT NOT NULL,
    id_usuario INT NOT NULL,
    id_tipo_evento INT NULL,
    fecha_evento DATE NULL,
    entrega_prevista DATE NOT NULL,
    devolucion_prevista DATE NOT NULL,
    entrega_real DATETIME NULL,
    devolucion_completa_real DATETIME NULL,
    estado ENUM(
        'pendiente',
        'confirmada',
        'entregada',
        'devuelta',
        'retrasada',
        'cerrada',
        'cancelada'
    ) NOT NULL DEFAULT 'pendiente',
    estado_financiero ENUM('pendiente', 'parcial', 'liquidado', 'cancelado')
        NOT NULL DEFAULT 'pendiente',
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    descuento DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_renta DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    deposito_requerido DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado_deposito ENUM(
        'no_requerido',
        'pendiente',
        'recibido',
        'devuelto_completo',
        'devuelto_parcial',
        'retenido'
    ) NOT NULL DEFAULT 'no_requerido',
    observaciones TEXT NULL,
    motivo_cancelacion VARCHAR(255) NULL,
    cerrado_en DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_rentas_folio (folio),
    KEY idx_rentas_id_cliente (id_cliente),
    KEY idx_rentas_id_usuario (id_usuario),
    KEY idx_rentas_id_tipo_evento (id_tipo_evento),
    KEY idx_rentas_estado (estado),
    KEY idx_rentas_entrega_prevista (entrega_prevista),
    KEY idx_rentas_devolucion_prevista (devolucion_prevista),
    CONSTRAINT fk_rentas_clientes
        FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_rentas_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_rentas_tipos_evento
        FOREIGN KEY (id_tipo_evento) REFERENCES tipos_evento (id_tipo_evento)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reservaciones (
    id_reservacion INT AUTO_INCREMENT PRIMARY KEY,
    folio VARCHAR(30) NOT NULL,
    id_cliente INT NOT NULL,
    id_prenda INT NOT NULL,
    -- Puede ser NULL cuando la solicitud fue enviada desde el frontend publico
    -- y todavia no ha sido atendida por el administrador.
    id_usuario INT NULL,
    id_tipo_evento INT NULL,
    id_renta_generada INT NULL,
    fecha_evento DATE NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('pendiente', 'confirmada', 'convertida', 'vencida', 'cancelada')
        NOT NULL DEFAULT 'pendiente',
    precio_acordado DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    anticipo_requerido DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    vence_en DATETIME NULL,
    observaciones TEXT NULL,
    motivo_cancelacion VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reservaciones_folio (folio),
    KEY idx_reservaciones_id_cliente (id_cliente),
    KEY idx_reservaciones_id_prenda (id_prenda),
    KEY idx_reservaciones_id_usuario (id_usuario),
    KEY idx_reservaciones_id_tipo_evento (id_tipo_evento),
    KEY idx_reservaciones_id_renta (id_renta_generada),
    KEY idx_reservaciones_periodo (fecha_inicio, fecha_fin),
    KEY idx_reservaciones_estado (estado),
    CONSTRAINT fk_reservaciones_clientes
        FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservaciones_prendas
        FOREIGN KEY (id_prenda) REFERENCES prendas (id_prenda)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservaciones_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_reservaciones_tipos_evento
        FOREIGN KEY (id_tipo_evento) REFERENCES tipos_evento (id_tipo_evento)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservaciones_rentas
        FOREIGN KEY (id_renta_generada) REFERENCES rentas (id_renta)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_rentas (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_renta INT NOT NULL,
    id_prenda INT NOT NULL,
    precio_aplicado DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado_detalle ENUM(
        'reservado',
        'entregado',
        'devuelto',
        'con_incidencia',
        'perdido',
        'cancelado'
    ) NOT NULL DEFAULT 'reservado',
    condicion_entrega VARCHAR(255) NULL,
    condicion_devolucion VARCHAR(255) NULL,
    fecha_entrega_real DATETIME NULL,
    fecha_devolucion_real DATETIME NULL,
    observaciones TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_detalle_renta_prenda (id_renta, id_prenda),
    KEY idx_detalle_id_renta (id_renta),
    KEY idx_detalle_id_prenda (id_prenda),
    KEY idx_detalle_estado (estado_detalle),
    CONSTRAINT fk_detalle_rentas
        FOREIGN KEY (id_renta) REFERENCES rentas (id_renta)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_detalle_prendas
        FOREIGN KEY (id_prenda) REFERENCES prendas (id_prenda)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOQUE 5. PAGOS, PENALIZACIONES Y MANTENIMIENTO
-- ============================================================================

CREATE TABLE pagos (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_renta INT NOT NULL,
    id_usuario INT NOT NULL,
    id_metodo_pago INT NOT NULL,
    fecha_pago DATETIME NOT NULL,
    tipo ENUM('anticipo', 'abono', 'liquidacion', 'deposito', 'devolucion_deposito')
        NOT NULL,
    importe DECIMAL(10,2) NOT NULL,
    referencia VARCHAR(100) NULL,
    estado ENUM('vigente', 'cancelado') NOT NULL DEFAULT 'vigente',
    observaciones TEXT NULL,
    motivo_cancelacion VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_pagos_referencia (referencia),
    KEY idx_pagos_id_renta (id_renta),
    KEY idx_pagos_id_usuario (id_usuario),
    KEY idx_pagos_id_metodo_pago (id_metodo_pago),
    KEY idx_pagos_fecha (fecha_pago),
    KEY idx_pagos_estado (estado),
    CONSTRAINT fk_pagos_rentas
        FOREIGN KEY (id_renta) REFERENCES rentas (id_renta)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pagos_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pagos_metodos
        FOREIGN KEY (id_metodo_pago) REFERENCES metodos_pago (id_metodo_pago)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE penalizaciones (
    id_penalizacion INT AUTO_INCREMENT PRIMARY KEY,
    id_renta INT NOT NULL,
    id_detalle INT NULL,
    id_usuario INT NOT NULL,
    tipo ENUM('retraso', 'mancha', 'dano', 'rotura', 'perdida', 'faltante', 'otro')
        NOT NULL,
    descripcion TEXT NOT NULL,
    importe DECIMAL(10,2) NOT NULL,
    fecha DATETIME NOT NULL,
    estado ENUM('vigente', 'pagada', 'cancelada') NOT NULL DEFAULT 'vigente',
    motivo_cancelacion VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_penalizaciones_id_renta (id_renta),
    KEY idx_penalizaciones_id_detalle (id_detalle),
    KEY idx_penalizaciones_id_usuario (id_usuario),
    KEY idx_penalizaciones_fecha (fecha),
    KEY idx_penalizaciones_estado (estado),
    CONSTRAINT fk_penalizaciones_rentas
        FOREIGN KEY (id_renta) REFERENCES rentas (id_renta)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_penalizaciones_detalle
        FOREIGN KEY (id_detalle) REFERENCES detalle_rentas (id_detalle)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_penalizaciones_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mantenimientos_prendas (
    id_mantenimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_prenda INT NOT NULL,
    id_usuario INT NOT NULL,
    tipo ENUM('limpieza', 'reparacion', 'inspeccion', 'ajuste', 'otro') NOT NULL,
    estado ENUM('pendiente', 'en_proceso', 'completado', 'cancelado')
        NOT NULL DEFAULT 'pendiente',
    descripcion TEXT NOT NULL,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NULL,
    costo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    proveedor VARCHAR(150) NULL,
    observaciones TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_mantenimientos_id_prenda (id_prenda),
    KEY idx_mantenimientos_id_usuario (id_usuario),
    KEY idx_mantenimientos_estado (estado),
    KEY idx_mantenimientos_fecha_inicio (fecha_inicio),
    CONSTRAINT fk_mantenimientos_prendas
        FOREIGN KEY (id_prenda) REFERENCES prendas (id_prenda)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_mantenimientos_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOQUE 6. DATOS SEMILLA BASICOS
-- Se usan identificadores explicitos porque la base acaba de reiniciarse.
-- Los datos de personas son ficticios y usan el dominio reservado .test.
-- ============================================================================

INSERT INTO roles (id_rol, nombre, descripcion, activo) VALUES
    (1, 'Administrador', 'Unico usuario interno con acceso al panel administrativo', 1);

INSERT INTO usuarios (
    id_usuario, id_rol, nombres, apellidos, nombre_usuario, correo,
    password_hash, activo, debe_cambiar_password
) VALUES
    (1, 1, 'Administrador', 'GalaRent', 'admin', 'admin@galarent.local',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 1, 1);

INSERT INTO clientes (
    id_cliente, nombres, apellidos, telefono, correo,
    identificacion_referencia, direccion, notas, activo
) VALUES
    (1, 'Ana', 'López Demo', '5550001001', 'ana.demo@example.test',
     'CLI-DEMO-001', 'Domicilio ficticio 101', 'Cliente ficticio', 1),
    (2, 'Carlos', 'Méndez Demo', '5550001002', 'carlos.demo@example.test',
     'CLI-DEMO-002', 'Domicilio ficticio 102', 'Cliente ficticio', 1),
    (3, 'Mariana', 'Torres Demo', '5550001003', 'mariana.demo@example.test',
     'CLI-DEMO-003', 'Domicilio ficticio 103', 'Cliente ficticio', 1),
    (4, 'Diego', 'Ramírez Demo', '5550001004', 'diego.demo@example.test',
     'CLI-DEMO-004', 'Domicilio ficticio 104', 'Cliente ficticio', 1),
    (5, 'Sofía', 'Navarro Demo', '5550001005', 'sofia.demo@example.test',
     'CLI-DEMO-005', 'Domicilio ficticio 105', 'Cliente ficticio', 1);

INSERT INTO categorias_prendas (id_categoria, nombre, descripcion, activo) VALUES
    (1, 'Vestido de gala', 'Vestidos largos para eventos formales', 1),
    (2, 'Vestido de XV años', 'Vestidos para celebraciones de quince años', 1),
    (3, 'Vestido de cóctel', 'Vestidos cortos o semiformales', 1),
    (4, 'Traje', 'Conjuntos formales para caballero', 1),
    (5, 'Smoking', 'Vestimenta de etiqueta para caballero', 1),
    (6, 'Zapatos', 'Calzado formal', 1),
    (7, 'Bolso', 'Bolsos y carteras para evento', 1),
    (8, 'Corbata', 'Corbatas formales', 1),
    (9, 'Moño', 'Moños para smoking o traje', 1),
    (10, 'Accesorio', 'Otros accesorios complementarios', 1);

INSERT INTO tallas (id_talla, nombre, descripcion, orden_visual, activo) VALUES
    (1, 'No aplica', 'Para accesorios sin talla', 0, 1),
    (2, 'XS', 'Extra chica', 10, 1),
    (3, 'S', 'Chica', 20, 1),
    (4, 'M', 'Mediana', 30, 1),
    (5, 'L', 'Grande', 40, 1),
    (6, 'XL', 'Extra grande', 50, 1),
    (7, '28', 'Talla numérica 28', 100, 1),
    (8, '30', 'Talla numérica 30', 110, 1),
    (9, '32', 'Talla numérica 32', 120, 1),
    (10, '34', 'Talla numérica 34', 130, 1),
    (11, '36', 'Talla numérica 36', 140, 1);

INSERT INTO colores (id_color, nombre, codigo_hex, activo) VALUES
    (1, 'Negro', '#000000', 1),
    (2, 'Blanco', '#FFFFFF', 1),
    (3, 'Rojo', '#C62828', 1),
    (4, 'Azul marino', '#0D1B4C', 1),
    (5, 'Rosa', '#EC4899', 1),
    (6, 'Dorado', '#D4AF37', 1),
    (7, 'Plateado', '#C0C0C0', 1),
    (8, 'Verde esmeralda', '#047857', 1),
    (9, 'Vino', '#722F37', 1),
    (10, 'Beige', '#D8C3A5', 1);

INSERT INTO tipos_evento (id_tipo_evento, nombre, descripcion, activo) VALUES
    (1, 'Boda', 'Ceremonia o recepción de boda', 1),
    (2, 'XV años', 'Fiesta de quince años', 1),
    (3, 'Graduación', 'Ceremonia o fiesta de graduación', 1),
    (4, 'Cena formal', 'Cena con vestimenta formal', 1),
    (5, 'Sesión fotográfica', 'Producción o sesión fotográfica', 1),
    (6, 'Evento social', 'Celebración social general', 1),
    (7, 'Evento empresarial', 'Ceremonia o reunión corporativa', 1),
    (8, 'Otro', 'Evento no clasificado', 1);

INSERT INTO metodos_pago (
    id_metodo_pago, nombre, descripcion, requiere_referencia, activo
) VALUES
    (1, 'Efectivo', 'Pago recibido en efectivo', 0, 1),
    (2, 'Transferencia', 'Transferencia registrada manualmente', 1, 1),
    (3, 'Otro', 'Otro método manual autorizado', 0, 1);

INSERT INTO prendas (
    id_prenda, id_categoria, id_talla, id_color, id_tipo_evento,
    codigo, nombre, descripcion, marca, publico_objetivo,
    precio_renta, valor_reposicion, estado, ubicacion, activo
) VALUES
    (1, 1, 4, 4, 1, 'VES-GAL-001', 'Vestido Aurora',
     'Vestido largo de corte A', 'Demo Atelier', 'dama',
     1200.00, 6500.00, 'disponible', 'Perchero A1', 1),
    (2, 1, 5, 8, 3, 'VES-GAL-002', 'Vestido Esmeralda',
     'Vestido largo formal', 'Demo Atelier', 'dama',
     1350.00, 7200.00, 'disponible', 'Perchero A2', 1),
    (3, 2, 3, 5, 2, 'VES-XV-001', 'Vestido Princesa Rosa',
     'Vestido amplio para quince años', 'Fiesta Demo', 'dama',
     2800.00, 15000.00, 'reservada', 'Perchero B1', 1),
    (4, 3, 4, 3, 4, 'VES-COC-001', 'Vestido Rubí',
     'Vestido corto de cóctel', 'Demo Atelier', 'dama',
     850.00, 4200.00, 'limpieza', 'Zona L1', 1),
    (5, 4, 9, 4, 7, 'TRA-001', 'Traje Ejecutivo Marino',
     'Traje formal de dos piezas', 'Sastrería Demo', 'caballero',
     1100.00, 7000.00, 'disponible', 'Perchero C1', 1),
    (6, 4, 10, 1, 3, 'TRA-002', 'Traje Clásico Negro',
     'Traje formal de dos piezas', 'Sastrería Demo', 'caballero',
     1050.00, 6800.00, 'rentada', 'Perchero C2', 1),
    (7, 5, 11, 1, 1, 'SMO-001', 'Smoking Medianoche',
     'Smoking con solapa satinada', 'Etiqueta Demo', 'caballero',
     1600.00, 9000.00, 'disponible', 'Perchero D1', 1),
    (8, 6, 7, 1, 1, 'ZAP-001', 'Zapato Oxford Negro',
     'Calzado formal de caballero', 'Calzado Demo', 'caballero',
     400.00, 2200.00, 'disponible', 'Estante Z1', 1),
    (9, 7, 1, 6, 4, 'BOL-001', 'Bolso Noche Dorado',
     'Bolso pequeño para evento', 'Accesorios Demo', 'dama',
     300.00, 1700.00, 'disponible', 'Estante A1', 1),
    (10, 8, 1, 9, 7, 'COR-001', 'Corbata Vino',
     'Corbata lisa', 'Accesorios Demo', 'caballero',
     180.00, 700.00, 'disponible', 'Cajón C1', 1),
    (11, 9, 1, 1, 1, 'MON-001', 'Moño Negro Clásico',
     'Moño ajustable', 'Accesorios Demo', 'caballero',
     150.00, 600.00, 'disponible', 'Cajón M1', 1),
    (12, 10, 1, 7, 2, 'ACC-001', 'Tiara Plateada',
     'Tiara decorativa', 'Accesorios Demo', 'dama',
     250.00, 1300.00, 'disponible', 'Vitrina A', 1);

INSERT INTO fotos_prendas (
    id_foto, id_prenda, ruta_archivo, texto_alternativo,
    es_principal, orden_visual, activo
) VALUES
    (1, 1, 'uploads/prendas/ves-gal-001-principal.jpg',
     'Vista frontal del Vestido Aurora', 1, 1, 1),
    (2, 5, 'uploads/prendas/tra-001-principal.jpg',
     'Vista frontal del Traje Ejecutivo Marino', 1, 1, 1);

INSERT INTO rentas (
    id_renta, folio, id_cliente, id_usuario, id_tipo_evento,
    fecha_evento, entrega_prevista, devolucion_prevista,
    entrega_real, estado, estado_financiero, subtotal, descuento,
    total_renta, deposito_requerido, estado_deposito, observaciones
) VALUES
    (1, 'REN-DEMO-001', 2, 1, 1,
     '2026-07-12', '2026-07-11', '2026-07-13',
     NULL, 'confirmada', 'parcial', 1380.00, 0.00,
     1380.00, 500.00, 'recibido', 'Renta confirmada de demostración'),
    (2, 'REN-DEMO-002', 3, 1, 3,
     '2026-07-04', '2026-07-03', '2026-07-05',
     '2026-07-03 16:00:00', 'entregada', 'liquidado', 1050.00, 0.00,
     1050.00, 500.00, 'recibido', 'Renta entregada de demostración');

INSERT INTO reservaciones (
    id_reservacion, folio, id_cliente, id_prenda, id_usuario,
    id_tipo_evento, id_renta_generada, fecha_evento, fecha_inicio,
    fecha_fin, estado, precio_acordado, anticipo_requerido,
    vence_en, observaciones
) VALUES
    (1, 'SOL-DEMO-001', 1, 3, NULL, 2, NULL,
     '2026-07-20', '2026-07-19', '2026-07-21', 'pendiente',
     2800.00, 1000.00, NULL,
     'Solicitud publica ficticia pendiente de revision por el administrador');

INSERT INTO detalle_rentas (
    id_detalle, id_renta, id_prenda, precio_aplicado,
    estado_detalle, condicion_entrega, fecha_entrega_real, observaciones
) VALUES
    (1, 1, 1, 1200.00, 'reservado', NULL, NULL, 'Detalle de demostración'),
    (2, 1, 10, 180.00, 'reservado', NULL, NULL, 'Detalle de demostración'),
    (3, 2, 6, 1050.00, 'entregado', 'Sin daños visibles',
     '2026-07-03 16:00:00', 'Detalle de demostración');

INSERT INTO pagos (
    id_pago, id_renta, id_usuario, id_metodo_pago, fecha_pago,
    tipo, importe, referencia, estado, observaciones
) VALUES
    (1, 1, 1, 1, '2026-07-01 11:00:00',
     'anticipo', 500.00, 'PAG-DEMO-001', 'vigente', 'Anticipo de prueba'),
    (2, 1, 1, 1, '2026-07-01 11:01:00',
     'deposito', 500.00, 'PAG-DEMO-002', 'vigente', 'Depósito de prueba'),
    (3, 2, 1, 2, '2026-07-03 15:30:00',
     'liquidacion', 1050.00, 'PAG-DEMO-003', 'vigente', 'Liquidación de prueba'),
    (4, 2, 1, 1, '2026-07-03 15:31:00',
     'deposito', 500.00, 'PAG-DEMO-004', 'vigente', 'Depósito de prueba');

INSERT INTO penalizaciones (
    id_penalizacion, id_renta, id_detalle, id_usuario, tipo,
    descripcion, importe, fecha, estado
) VALUES
    (1, 2, 3, 1, 'retraso',
     'Penalización ficticia para probar el módulo', 150.00,
     '2026-07-06 10:00:00', 'vigente');

INSERT INTO mantenimientos_prendas (
    id_mantenimiento, id_prenda, id_usuario, tipo, estado,
    descripcion, fecha_inicio, fecha_fin, costo, proveedor, observaciones
) VALUES
    (1, 4, 1, 'limpieza', 'en_proceso',
     'Limpieza posterior a renta de demostración',
     '2026-07-03 10:00:00', NULL, 180.00,
     'Tintorería Demo', 'Registro académico ficticio');

-- ============================================================================
-- BLOQUE 7. COMPROBACION FINAL
-- Cada consulta devuelve el total de una tabla.
-- ============================================================================

SELECT 'roles' AS tabla, COUNT(*) AS total FROM roles;
SELECT 'usuarios' AS tabla, COUNT(*) AS total FROM usuarios;
SELECT 'clientes' AS tabla, COUNT(*) AS total FROM clientes;
SELECT 'categorias_prendas' AS tabla, COUNT(*) AS total FROM categorias_prendas;
SELECT 'tallas' AS tabla, COUNT(*) AS total FROM tallas;
SELECT 'colores' AS tabla, COUNT(*) AS total FROM colores;
SELECT 'tipos_evento' AS tabla, COUNT(*) AS total FROM tipos_evento;
SELECT 'metodos_pago' AS tabla, COUNT(*) AS total FROM metodos_pago;
SELECT 'prendas' AS tabla, COUNT(*) AS total FROM prendas;
SELECT 'fotos_prendas' AS tabla, COUNT(*) AS total FROM fotos_prendas;
SELECT 'reservaciones' AS tabla, COUNT(*) AS total FROM reservaciones;
SELECT 'rentas' AS tabla, COUNT(*) AS total FROM rentas;
SELECT 'detalle_rentas' AS tabla, COUNT(*) AS total FROM detalle_rentas;
SELECT 'pagos' AS tabla, COUNT(*) AS total FROM pagos;
SELECT 'penalizaciones' AS tabla, COUNT(*) AS total FROM penalizaciones;
SELECT 'mantenimientos_prendas' AS tabla, COUNT(*) AS total FROM mantenimientos_prendas;

SHOW TABLES;

-- Fin de galarent_schema_corregido.sql
