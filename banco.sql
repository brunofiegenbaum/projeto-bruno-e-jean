CREATE DATABASE IF NOT EXISTS projetosemestre CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_unicode_ci;

USE projetosemestre;

CREATE TABLE
    IF NOT EXISTS usuarios (
        id_usuario INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE
    IF NOT EXISTS veiculos (
        id_veiculo INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        marca VARCHAR(50) NOT NULL,
        modelo VARCHAR(50) NOT NULL,
        ano INT NOT NULL,
        preco DECIMAL(10, 2) NOT NULL,
        quilometragem INT NOT NULL DEFAULT 0,
        foto VARCHAR(255) DEFAULT NULL,
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario) ON DELETE RESTRICT ON UPDATE RESTRICT
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO
    usuarios (nome, email)
SELECT
    'Bruno',
    'bruno@exemplo.com'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            usuarios
        WHERE
            email = 'bruno@exemplo.com'
    );

INSERT INTO
    usuarios (nome, email)
SELECT
    'Jean',
    'jean@exemplo.com'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            usuarios
        WHERE
            email = 'jean@exemplo.com'
    );

INSERT INTO
    usuarios (nome, email)
SELECT
    'Carlos',
    'carlos@exemplo.com'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            usuarios
        WHERE
            email = 'carlos@exemplo.com'
    );

INSERT INTO
    usuarios (nome, email)
SELECT
    'Ana',
    'ana@exemplo.com'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            usuarios
        WHERE
            email = 'ana@exemplo.com'
    );

INSERT INTO
    usuarios (nome, email)
SELECT
    'Pedro',
    'pedro@exemplo.com'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            usuarios
        WHERE
            email = 'pedro@exemplo.com'
    );

INSERT INTO
    veiculos (
        id_usuario,
        marca,
        modelo,
        ano,
        preco,
        quilometragem,
        foto
    )
SELECT
    id_usuario,
    'Fiat',
    'Uno',
    2015,
    29000,
    95000,
    NULL
FROM
    usuarios
WHERE
    email = 'bruno@exemplo.com'
    AND NOT EXISTS (
        SELECT
            1
        FROM
            veiculos
        WHERE
            marca = 'Fiat'
            AND modelo = 'Uno'
            AND ano = 2015
            AND id_usuario = usuarios.id_usuario
    )
LIMIT
    1;

INSERT INTO
    veiculos (
        id_usuario,
        marca,
        modelo,
        ano,
        preco,
        quilometragem,
        foto
    )
SELECT
    id_usuario,
    'Volkswagen',
    'Gol',
    2018,
    45000,
    65000,
    NULL
FROM
    usuarios
WHERE
    email = 'jean@exemplo.com'
    AND NOT EXISTS (
        SELECT
            1
        FROM
            veiculos
        WHERE
            marca = 'Volkswagen'
            AND modelo = 'Gol'
            AND ano = 2018
            AND id_usuario = usuarios.id_usuario
    )
LIMIT
    1;

INSERT INTO
    veiculos (
        id_usuario,
        marca,
        modelo,
        ano,
        preco,
        quilometragem,
        foto
    )
SELECT
    id_usuario,
    'Chevrolet',
    'Onix',
    2020,
    62000,
    42000,
    NULL
FROM
    usuarios
WHERE
    email = 'carlos@exemplo.com'
    AND NOT EXISTS (
        SELECT
            1
        FROM
            veiculos
        WHERE
            marca = 'Chevrolet'
            AND modelo = 'Onix'
            AND ano = 2020
            AND id_usuario = usuarios.id_usuario
    )
LIMIT
    1;

INSERT INTO
    veiculos (
        id_usuario,
        marca,
        modelo,
        ano,
        preco,
        quilometragem,
        foto
    )
SELECT
    id_usuario,
    'Hyundai',
    'HB20',
    2021,
    68000,
    31000,
    NULL
FROM
    usuarios
WHERE
    email = 'ana@exemplo.com'
    AND NOT EXISTS (
        SELECT
            1
        FROM
            veiculos
        WHERE
            marca = 'Hyundai'
            AND modelo = 'HB20'
            AND ano = 2021
            AND id_usuario = usuarios.id_usuario
    )
LIMIT
    1;

INSERT INTO
    veiculos (
        id_usuario,
        marca,
        modelo,
        ano,
        preco,
        quilometragem,
        foto
    )
SELECT
    id_usuario,
    'Toyota',
    'Corolla',
    2022,
    115000,
    28000,
    NULL
FROM
    usuarios
WHERE
    email = 'pedro@exemplo.com'
    AND NOT EXISTS (
        SELECT
            1
        FROM
            veiculos
        WHERE
            marca = 'Toyota'
            AND modelo = 'Corolla'
            AND ano = 2022
            AND id_usuario = usuarios.id_usuario
    )
LIMIT
    1;