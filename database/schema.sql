CREATE DATABASE IF NOT EXISTS laboratorio_eav
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE laboratorio_eav;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    id_categoria INT NOT NULL,
    CONSTRAINT fk_productos_categoria
        FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

CREATE TABLE atributos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE valores_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    atributo_id INT NOT NULL,
    valor VARCHAR(255) NOT NULL,
    CONSTRAINT uq_producto_atributo UNIQUE (producto_id, atributo_id),
    CONSTRAINT fk_valores_producto
        FOREIGN KEY (producto_id) REFERENCES productos(id),
    CONSTRAINT fk_valores_atributo
        FOREIGN KEY (atributo_id) REFERENCES atributos(id)
);
