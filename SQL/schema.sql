-- Crear esquema desis si no existe
CREATE SCHEMA IF NOT EXISTS desis;

-- Drop tables si es que existen
DROP TABLE IF EXISTS desis.product_material;
DROP TABLE IF EXISTS desis.products;
DROP TABLE IF EXISTS desis.materials;
DROP TABLE IF EXISTS desis.currencies;
DROP TABLE IF EXISTS desis.branches;
DROP TABLE IF EXISTS desis.warehouses;

-- Create table BODEGAS
CREATE TABLE desis.warehouses (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Create table SUCURSALES
CREATE TABLE desis.branches (
    id SERIAL PRIMARY KEY,
    warehouse_id INTEGER REFERENCES desis.warehouses(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL
);

-- Create table MONEDAS
CREATE TABLE desis.currencies (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Create table MATERIALES
CREATE TABLE desis.materials (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Create table PRODUCTOS
CREATE TABLE desis.products (
    id SERIAL PRIMARY KEY,
    product_code VARCHAR(15) NOT NULL UNIQUE,
    product_name VARCHAR(50) NOT NULL,
    warehouse_id INTEGER NOT NULL REFERENCES desis.warehouses(id),
    branch_id INTEGER NOT NULL REFERENCES desis.branches(id),
    currency_id INTEGER NOT NULL REFERENCES desis.currencies(id),
    price NUMERIC(10,2) NOT NULL CHECK (price > 0),
    description TEXT NOT NULL CHECK (char_length(description) BETWEEN 10 AND 1000)
);

-- Create table relacion many-to-many entre PRODUCTOS y MATERIALES
CREATE TABLE desis.product_material (
    product_id INTEGER REFERENCES desis.products(id) ON DELETE CASCADE,
    material_id INTEGER REFERENCES desis.materials(id) ON DELETE CASCADE,
    PRIMARY KEY (product_id, material_id)
);
