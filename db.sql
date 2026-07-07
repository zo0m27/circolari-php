CREATE DATABASE IF NOT EXISTS circolari;
USE circolari;

CREATE TABLE IF NOT EXISTS utenti (
    idutente    INT AUTO_INCREMENT PRIMARY KEY,
    cognome     VARCHAR(30)  NOT NULL,
    nome        VARCHAR(30)  NOT NULL,
    datanascita DATE         NOT NULL,
    email       VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    foto        VARCHAR(100) DEFAULT 'default.png',
    chi         ENUM('amministratore','presidenza','studente','docente') NOT NULL,
    stato       ENUM('attivo','diplomato') NOT NULL DEFAULT 'attivo'
);

CREATE TABLE IF NOT EXISTS circolari (
    nprotocollo INT AUTO_INCREMENT PRIMARY KEY,
    dataupload  DATE         NOT NULL,
    titolo      VARCHAR(150) NOT NULL,
    perchi      ENUM('studenti','docenti','entrambi') NOT NULL,
    nomepdf     VARCHAR(150) NOT NULL,
    idutente    INT          NOT NULL,
    FOREIGN KEY (idutente) REFERENCES utenti(idutente) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Public schema only. Create users through the application admin panel.
