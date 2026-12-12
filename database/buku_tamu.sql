-- Database Buku Tamu (fitur bonus)
-- Import lewat phpMyAdmin: tab Import > pilih file ini > Go

CREATE DATABASE IF NOT EXISTS buku_tamu
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE buku_tamu;

CREATE TABLE IF NOT EXISTS tamu (
  id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama  VARCHAR(80)  NOT NULL,
  email VARCHAR(50)  NOT NULL,
  pesan VARCHAR(500) NOT NULL
);
