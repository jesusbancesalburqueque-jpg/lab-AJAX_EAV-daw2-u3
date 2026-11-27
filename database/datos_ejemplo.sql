USE laboratorio_eav;

INSERT INTO categorias (id, nombre) VALUES
    (1, 'Ropa de Hombre'),
    (2, 'Teléfonos');

INSERT INTO atributos (id, nombre) VALUES
    (1, 'Marca'),
    (2, 'Color'),
    (3, 'Talla'),
    (4, 'Año'),
    (5, 'Sist. Operativo'),
    (6, 'Almacenamiento');

INSERT INTO productos (id, nombre, id_categoria) VALUES
    (1, 'Polo Casual', 1),
    (2, 'Smartphone X1', 2);

INSERT INTO valores_productos (producto_id, atributo_id, valor) VALUES
    (1, 1, 'Lacoste'),
    (1, 2, 'Rojo'),
    (1, 3, 'L'),
    (2, 1, 'Samsung'),
    (2, 4, '2025'),
    (2, 5, 'Android 15'),
    (2, 6, '256GB'),
    (2, 2, 'Azul');
