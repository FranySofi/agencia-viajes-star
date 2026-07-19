-- Base de datos: AGENCIA
-- Motor: PostgreSQL

DROP TABLE IF EXISTS reserva  CASCADE;
DROP TABLE IF EXISTS vuelo    CASCADE;
DROP TABLE IF EXISTS hotel    CASCADE;

-- Tabla VUELO
CREATE TABLE vuelo (
    id_vuelo           SERIAL        PRIMARY KEY,
    origen             VARCHAR(100)  NOT NULL,
    destino            VARCHAR(100)  NOT NULL,
    fecha              DATE          NOT NULL,
    plazas_disponibles INTEGER       NOT NULL CHECK (plazas_disponibles >= 0),
    precio             NUMERIC(10,2) NOT NULL CHECK (precio > 0)
);

-- Tabla HOTEL
CREATE TABLE hotel (
    id_hotel                 SERIAL        PRIMARY KEY,
    nombre                   VARCHAR(100)  NOT NULL,
    ubicacion                VARCHAR(200)  NOT NULL,
    habitaciones_disponibles INTEGER       NOT NULL CHECK (habitaciones_disponibles >= 0),
    tarifa_noche             NUMERIC(10,2) NOT NULL CHECK (tarifa_noche > 0)
);

-- Tabla RESERVA (claves foráneas a VUELO y HOTEL)
CREATE TABLE reserva (
    id_reserva    SERIAL   PRIMARY KEY,
    id_cliente    INTEGER  NOT NULL,
    fecha_reserva DATE     NOT NULL DEFAULT CURRENT_DATE,
    id_vuelo      INTEGER  REFERENCES vuelo(id_vuelo) ON DELETE SET NULL,
    id_hotel      INTEGER  REFERENCES hotel(id_hotel) ON DELETE SET NULL
);

-- Datos de prueba: vuelos
INSERT INTO vuelo (origen, destino, fecha, plazas_disponibles, precio) VALUES
    ('Santiago', 'Buenos Aires',     '2026-08-10', 180, 150.00),
    ('Santiago', 'Miami',            '2026-08-20', 220, 480.00),
    ('Santiago', 'Madrid',           '2026-09-05', 200, 720.00),
    ('Santiago', 'Lima',             '2026-08-25', 150, 210.00),
    ('Santiago', 'Ciudad de México', '2026-09-15', 190, 390.00);

-- Datos de prueba: hoteles
INSERT INTO hotel (nombre, ubicacion, habitaciones_disponibles, tarifa_noche) VALUES
    ('Hotel Gran Pacífico',  'Buenos Aires, Argentina',   45, 120.00),
    ('Miami Beach Resort',   'Miami, Estados Unidos',     80, 195.00),
    ('Hotel Palace Madrid',  'Madrid, España',            60, 210.00),
    ('Hotel Lima Plaza',     'Lima, Perú',                55,  95.00),
    ('Hotel Azteca',         'Ciudad de México, México',  70, 140.00);

-- Datos de prueba: 10 reservas
-- Gran Pacífico → 3 reservas (aparece en HAVING > 2)
-- Miami Beach   → 4 reservas (aparece en HAVING > 2)
-- Palace Madrid → 2 reservas (no aparece)
-- Lima Plaza    → 1 reserva  (no aparece)
INSERT INTO reserva (id_cliente, fecha_reserva, id_vuelo, id_hotel) VALUES
    (1,  '2026-07-15', 1, 1),
    (2,  '2026-07-16', 2, 2),
    (3,  '2026-07-17', 1, 1),
    (4,  '2026-07-18', 2, 2),
    (5,  '2026-07-19', 3, 1),
    (6,  '2026-07-20', 3, 2),
    (7,  '2026-07-21', 4, 3),
    (8,  '2026-07-22', 2, 2),
    (9,  '2026-07-23', 5, 3),
    (10, '2026-07-24', 1, 4);
