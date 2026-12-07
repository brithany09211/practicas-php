CREATE DATABASE IF NOT EXISTS facturas_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE facturas_db;

CREATE TABLE IF NOT EXISTS facturas (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    numero_factura VARCHAR(30) NOT NULL UNIQUE,
    cliente VARCHAR(150) NOT NULL,
    fecha_emision DATE NOT NULL,
    base_imponible DECIMAL(10, 2) NOT NULL,
    iva_porcentaje INT NOT NULL DEFAULT 21,
    total DECIMAL(10, 2) NOT NULL
);

INSERT INTO facturas
    (numero_factura, cliente, fecha_emision, base_imponible, iva_porcentaje, total)
VALUES
    ('FAC-2026-001', 'Prueba1', '2026-01-15', 100.00, 21, 121.00),
    ('FAC-2026-002', 'Taller', '2026-02-02', 250.50, 21, 303.11),
    ('FAC-2026-003', 'Estudio', '2026-03-10', 80.00, 10, 88.00);
