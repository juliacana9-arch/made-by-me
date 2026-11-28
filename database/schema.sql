-- MADE BY ME - Esquema de base de datos
CREATE DATABASE IF NOT EXISTS made_by_me_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE made_by_me_db;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  telefono VARCHAR(30) NULL,
  direccion VARCHAR(255) NULL,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  slug VARCHAR(80) NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nombre VARCHAR(150) NOT NULL UNIQUE,
  descripcion TEXT NULL,
  precio DECIMAL(10,2) NOT NULL,
  imagen VARCHAR(255) NOT NULL,
  destacado TINYINT(1) NOT NULL DEFAULT 0,
  disponible TINYINT(1) NOT NULL DEFAULT 1,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS carrito (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL DEFAULT 1,
  agregado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unico_usuario_producto (usuario_id, producto_id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favoritos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  producto_id INT NOT NULL,
  agregado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unico_fav_usuario_producto (usuario_id, producto_id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  metodo_pago ENUM('transferencia','tarjeta','contra_entrega') NOT NULL,
  tarjeta_ultimos4 VARCHAR(4) NULL,
  tarjeta_marca VARCHAR(20) NULL,
  estado ENUM('pendiente','confirmado','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  factura_enviada TINYINT(1) NOT NULL DEFAULT 0,
  nombre_envio VARCHAR(120) NOT NULL,
  telefono_envio VARCHAR(30) NOT NULL,
  correo_envio VARCHAR(150) NULL,
  direccion_envio VARCHAR(255) NOT NULL,
  notas TEXT NULL,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedido_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NULL,
  nombre_producto VARCHAR(150) NOT NULL,
  cantidad INT NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== DATOS INICIALES =====================

INSERT INTO categorias (nombre, slug, descripcion) VALUES
  ('Bordado', 'bordado', 'Bordado artesanal en hilo, hecho a mano'),
  ('Serigrafía', 'serigrafia', 'Estampado a todo color con tintas duraderas'),
  ('Sublimación', 'sublimacion', 'Impresión a color transferida con calor')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, destacado, disponible) VALUES
  ((SELECT id FROM categorias WHERE slug='bordado'), 'Almohadas Personalizadas', 'Bordadas o estampadas con nombres, fotos, fechas especiales o el diseño que imagines.', 150.00, 'img/catalog-pillows.jpg', 1, 1),
  ((SELECT id FROM categorias WHERE slug='bordado'), 'Sábanas Bordadas', 'Juegos de sábanas con iniciales o motivos bordados a tu gusto.', 280.00, 'img/catalog-sabanas.jpg', 0, 1),
  ((SELECT id FROM categorias WHERE slug='bordado'), 'Cobijas y Pachones', 'Cálidos y suaves, personalizados para toda la familia.', 220.00, 'img/catalog-cobijas.jpg', 0, 1),
  ((SELECT id FROM categorias WHERE slug='bordado'), 'Sets para Bebé', 'Mantitas y almohaditas tiernas para recibir a los más pequeños.', 180.00, 'img/catalog-bebe.jpg', 0, 1),
  ((SELECT id FROM categorias WHERE slug='serigrafia'), 'Camisetas Personalizadas', 'Estampado a todo color con tintas resistentes al lavado.', 95.00, 'img/merch-camisetas.jpg', 1, 1),
  ((SELECT id FROM categorias WHERE slug='serigrafia'), 'Bolsa Tote Personalizada', 'Bolsa de tela estampada con tu diseño, ideal para el día a día.', 85.00, 'img/merch-bolsa.jpg', 0, 1),
  ((SELECT id FROM categorias WHERE slug='sublimacion'), 'Tazas de Peltre (Par)', 'Tazas esmaltadas con diseño a todo color, resistentes y con estilo.', 120.00, 'img/merch-tazas.jpg', 0, 1),
  ((SELECT id FROM categorias WHERE slug='sublimacion'), 'Taza Blanca Personalizada', 'Taza cerámica con tu foto, frase o diseño favorito.', 75.00, 'img/merch-taza-blanca.jpg', 1, 1),
  ((SELECT id FROM categorias WHERE slug='sublimacion'), 'Termo Personalizado', 'Termo de acero con diseño sublimado, mantiene tus bebidas a temperatura.', 135.00, 'img/merch-termos.jpg', 0, 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);
