CREATE DATABASE IF NOT EXISTS db_praktikum;
USE db_praktikum;

CREATE TABLE liga (
  kode CHAR(3) NOT NULL PRIMARY KEY,
  negara VARCHAR(15),
  champion INT
);
INSERT INTO liga VALUES ('Jer','Jerman',4), ('Spa','Spanyol',3), ('Eng','English',3);

CREATE TABLE buku_tamu (
  id_bt INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  email VARCHAR(50),
  isi TEXT
);