--Tabla de bodegas
CREATE TABLE bodegas (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

--Tabla de sucursales
CREATE TABLE sucursales (
    id SERIAL PRIMARY KEY,
    id_bodega INT REFERENCES bodegas(id),
    nombre VARCHAR(50) NOT NULL
);

--Tabla de monedas
CREATE TABLE monedas (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

--Tabla de productos
CREATE TABLE productos (
    codigo VARCHAR(15) PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    id_bodega INT REFERENCES bodegas(id),
    id_sucursal INT REFERENCES sucursales(id),
    id_moneda INT REFERENCES monedas(id),
    precio NUMERIC(10,2) NOT NULL,
    plastico BOOLEAN,
    metal BOOLEAN,
    madera BOOLEAN,
    vidrio BOOLEAN,
    textil BOOLEAN,
    descripcion TEXT NOT NULL
);