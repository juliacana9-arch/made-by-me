USE made_by_me_db;

-- Galería de imágenes adicionales por producto (hasta 5)
CREATE TABLE IF NOT EXISTS producto_imagenes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  imagen VARCHAR(255) NOT NULL,
  orden INT NOT NULL DEFAULT 0,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Opciones de color/estilo por producto (simple lista de nombres)
CREATE TABLE IF NOT EXISTS producto_colores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  nombre VARCHAR(60) NOT NULL,
  orden INT NOT NULL DEFAULT 0,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Personalización por artículo del carrito (cada línea es única, ya no se
-- combinan por producto porque cada una puede pedir algo distinto)
ALTER TABLE carrito
  ADD COLUMN IF NOT EXISTS color VARCHAR(60) NULL AFTER cantidad,
  ADD COLUMN IF NOT EXISTS descripcion_personalizacion TEXT NULL AFTER color,
  ADD COLUMN IF NOT EXISTS imagen_referencia VARCHAR(255) NULL AFTER descripcion_personalizacion;

ALTER TABLE carrito DROP INDEX unico_usuario_producto;

-- Lo mismo para el detalle del pedido, para que quede guardado lo que pidió
ALTER TABLE pedido_items
  ADD COLUMN IF NOT EXISTS color VARCHAR(60) NULL AFTER cantidad,
  ADD COLUMN IF NOT EXISTS descripcion_personalizacion TEXT NULL AFTER color,
  ADD COLUMN IF NOT EXISTS imagen_referencia VARCHAR(255) NULL AFTER descripcion_personalizacion;
