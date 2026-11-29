CREATE DATABASE IF NOT EXISTS bitbase
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bitbase;

CREATE TABLE categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    marca VARCHAR(60) NOT NULL,
    modelo VARCHAR(60) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(9, 2) UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL,
    foto VARCHAR(180),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

CREATE TABLE clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT UNSIGNED NOT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(14, 2) UNSIGNED NOT NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

CREATE TABLE detalle_pedido (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NULL,
    nombre_producto VARCHAR(120) NOT NULL,
    cantidad SMALLINT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(9, 2) UNSIGNED NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categorias (id, nombre) VALUES
    (1, 'Ratones'),
    (2, 'Teclados'),
    (3, 'Memoria RAM'),
    (4, 'Fuentes'),
    (5, 'Tarjetas graficas'),
    (6, 'Almacenamiento');

INSERT INTO productos (categoria_id, nombre, marca, modelo, descripcion, precio, stock, foto) VALUES
    (1, 'Nexo Pulse M1', 'Nexo', 'Pulse M1',
     'Ratón óptico de 8.000 DPI con seis botones, rueda de goma y cable USB de 1,8 m. Su forma está pensada para diestros.', 29.90, 16, 'assets/img/raton.webp'),
    (2, 'Keystack Core TKL', 'Keystack', 'Core TKL',
     'Teclado mecánico de 88 teclas con distribución española, interruptores lineales y cable USB-C extraíble.', 74.90, 9, 'assets/img/teclado.webp'),
    (3, 'Volt DDR4 32 GB', 'Volt', 'V32-3600',
     'Kit de dos módulos de memoria DDR4 de 16 GB a 3.600 MT/s, con latencia CL18 y perfil XMP.', 69.90, 12, 'assets/img/ram.webp'),
    (4, 'Flux Modular 650 W', 'Flux', 'FM650',
     'Fuente de alimentación ATX de 650 W con certificación 80 PLUS Gold, cableado modular y ventilador de 120 mm.', 89.90, 8, 'assets/img/fuente.webp'),
    (5, 'Nexo Vector G8', 'Nexo', 'Vector G8',
     'Tarjeta gráfica PCIe 4.0 de doble ventilador con 8 GB de memoria GDDR6, tres salidas DisplayPort y una HDMI.', 269.90, 4, NULL),
    (6, 'Volt Nitro NVMe 1 TB', 'Volt', 'N1000',
     'Unidad SSD M.2 2280 de 1 TB con interfaz NVMe PCIe 4.0. Lectura secuencial de hasta 5.000 MB/s.', 64.90, 15, NULL),
    (1, 'Nexo Air M2', 'Nexo', 'Air M2',
     'Ratón inalámbrico con conexión de 2,4 GHz, sensor óptico de 12.000 DPI y carga por USB-C.', 44.90, 1, NULL),
    (2, 'Keystack Mini 65', 'Keystack', 'Mini 65',
     'Teclado mecánico compacto de 68 teclas en español, con interruptores táctiles y conexión USB-C.', 59.90, 0, NULL),
    (3, 'Volt DDR5 32 GB', 'Volt', 'V32-6000',
     'Kit de dos módulos DDR5 de 16 GB a 6.000 MT/s con latencia CL36 y perfil EXPO.', 109.90, 6, NULL),
    (4, 'Flux Bronze 550 W', 'Flux', 'FB550',
     'Fuente de alimentación ATX de 550 W con certificación 80 PLUS Bronze y cables fijos.', 54.90, 7, NULL),
    (5, 'Nexo Vector G12', 'Nexo', 'Vector G12',
     'Tarjeta gráfica PCIe 4.0 con 12 GB de memoria GDDR6 y disipador de triple ventilador.', 389.90, 0, NULL),
    (6, 'Volt SATA SSD 500 GB', 'Volt', 'S500',
     'SSD SATA III de 2,5 pulgadas y 500 GB, con lectura secuencial de hasta 550 MB/s.', 34.90, 11, NULL);
