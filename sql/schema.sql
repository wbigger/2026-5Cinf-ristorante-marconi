-- ============================================================
-- Ristorante Marconi - Schema Database
-- ============================================================

CREATE DATABASE IF NOT EXISTS ristorante_marconi
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ristorante_marconi;

-- ------------------------------------------------------------
-- Tabella PROVINCE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS PROVINCE (
    IdProvincia     INT             NOT NULL AUTO_INCREMENT,
    NomeProvincia   VARCHAR(20)     NOT NULL,
    SiglaProvincia  CHAR(2)         NOT NULL,
    Regione         VARCHAR(20)     NOT NULL,
    PRIMARY KEY (IdProvincia)
);

-- ------------------------------------------------------------
-- Tabella CANTINA
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS CANTINA (
    IdCantina   INT             NOT NULL AUTO_INCREMENT,
    Nome        VARCHAR(50)     NOT NULL,
    IdProvincia INT             NOT NULL,
    PRIMARY KEY (IdCantina),
    FOREIGN KEY (IdProvincia) REFERENCES PROVINCE (IdProvincia)
);

-- ------------------------------------------------------------
-- Tabella VINO
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS VINO (
    IdVino      INT             NOT NULL AUTO_INCREMENT,
    NomeVino    VARCHAR(50)     NOT NULL,
    TipoVino    VARCHAR(10)     NOT NULL,
    Annata      INT             NOT NULL,
    IdCantina   INT             NOT NULL,
    PRIMARY KEY (IdVino),
    FOREIGN KEY (IdCantina) REFERENCES CANTINA (IdCantina)
);

-- ============================================================
-- Dati di esempio
-- ============================================================

INSERT INTO PROVINCE (NomeProvincia, SiglaProvincia, Regione) VALUES
('Siena',       'SI', 'Toscana'),
('Firenze',     'FI', 'Toscana'),
('Bolzano',     'BZ', 'Trentino-Alto Adige'),
('Verona',      'VR', 'Veneto'),
('Cuneo',       'CN', 'Piemonte'),
('Asti',        'AT', 'Piemonte'),
('Trento',      'TN', 'Trentino-Alto Adige'),
('Perugia',     'PG', 'Umbria');

INSERT INTO CANTINA (Nome, IdProvincia) VALUES
('Siro Pacenti',            1),
('Antinori',                2),
('Tenuta San Guido',        1),
('Elena Walch',             3),
('Allegrini',               4),
('Gaja',                    5),
('Vietti',                  6),
('Feudi di San Gregorio',   8);

INSERT INTO VINO (NomeVino, TipoVino, Annata, IdCantina) VALUES
('Brunello di Montalcino',  'Rosso',    2014, 1),
('Tignanello',              'Rosso',    2016, 2),
('Sassicaia',               'Rosso',    2015, 3),
('Gewurztraminer',          'Bianco',   2020, 4),
('Amarone della Valpolicella', 'Rosso', 2013, 5),
('Barolo Sperss',           'Rosso',    2012, 6),
('Barolo Rocche',           'Rosso',    2017, 7),
('Fiano di Avellino',       'Bianco',   2021, 8);
