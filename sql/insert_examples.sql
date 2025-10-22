
INSERT INTO bodegas (nombre)
VALUES
('Bodega 1'),
('Bodega 2'),
('Bodega 3');

INSERT INTO monedas (nombre)
VALUES
('DÓLAR'),
('PESOS CHILENOS'),
('EURO');

INSERT INTO sucursales (id_bodega, nombre)
VALUES
(1, 'Sucursal 1'),
(1, 'Sucursal 3'),
(2, 'Sucursal 4'),
(2, 'Sucursal 2'),
(2, 'Sucursal 5'),
(3, 'Sucursal 6');




INSERT INTO productos (codigo,nombre,id_bodega,id_sucursal,id_moneda,precio,plastico,metal,madera,vidrio,textil,descripcion)
VALUES
('PROD02A', 'Set de Cuchillos', 1, 1, 1, 49.99, TRUE, FALSE, TRUE, FALSE, TRUE, 'Descripción del Producto de Prueba 1'),
('PROD02B', 'Set de Cucharas', 1, 2, 2, 7900, FALSE, TRUE, FALSE, TRUE, FALSE, 'Descripción del Producto de Prueba 2');


