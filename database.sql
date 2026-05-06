CREATE DATABASE gestionarticulos;

USE gestionarticulos;

CREATE TABLE articulo(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    marca VARCHAR(100),
    cantidad INT,
    bodega VARCHAR(100)
);