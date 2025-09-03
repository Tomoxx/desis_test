-- Datos iniciales para las tablas
INSERT INTO desis.warehouses (name) VALUES 
('Bodega Viña del Mar'), 
('Bodega Santiago'), 
('Bodega Concepción');

INSERT INTO desis.branches (warehouse_id, name) VALUES 
(1, 'Sucursal Viña del Mar'),
(1, 'Sucursal Valparaíso'),
(1, 'Sucursal Quilpué'),
(2, 'Sucursal Santiago Centro'),
(2, 'Sucursal Las Condes'),
(2, 'Sucursal La Reina'),
(2, 'Sucursal Recoleta'),
(2, 'Sucursal Maipú'),
(3, 'Sucursal Concepción');

INSERT INTO desis.currencies (name) VALUES 
('USD'), 
('EURO'),
('CLP'); 

INSERT INTO desis.materials (name) VALUES 
('Plástico'), 
('Metal'),
('Madera'), 
('Vidrio'), 
('Textil');
