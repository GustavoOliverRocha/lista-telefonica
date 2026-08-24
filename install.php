<?php
require_once 'config/config.php';
require_once 'libs/helpers.php';
require_once 'database/DbConnect.php';

use Database\DbConnect;

$sql = '
    CREATE TABLE IF NOT EXISTS usuario(
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        uuid VARCHAR(36) UNIQUE,
        nome VARCHAR(36),
        login VARCHAR(36),
        senha VARCHAR(36),
        created DATETIME DEFAULT current_timestamp(),
        updated DATETIME DEFAULT NULL ON UPDATE current_timestamp()
    );

    CREATE TABLE IF NOT EXISTS contato(
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        uuid VARCHAR(36) UNIQUE,
        usuario_id INT,
        usuario_uuid VARCHAR(36),
        nome VARCHAR(36),
        descricao VARCHAR(60),
        created DATETIME DEFAULT current_timestamp(),
        updated DATETIME DEFAULT NULL ON UPDATE current_timestamp()
    );

    CREATE TABLE IF NOT EXISTS telefone(
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        uuid VARCHAR(36) UNIQUE,
        contato_id INT,
        contato_uuid VARCHAR(36),
        numero VARCHAR(36),
        tipo VARCHAR(36),
        created DATETIME DEFAULT current_timestamp(),
        updated DATETIME DEFAULT NULL ON UPDATE current_timestamp()
    );
';

$return = (new DbConnect)->exec($sql);
dd($return);