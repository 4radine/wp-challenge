CREATE DATABASE db_inventaris_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_inventaris_lab;

CREATE TABLE komponen (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama    VARCHAR(150) NOT NULL,
    merk    VARCHAR(100) NOT NULL,
    tahun   SMALLINT UNSIGNED NOT NULL,
    stok    INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

INSERT INTO komponen (nama, merk, tahun, stok) VALUES
('KY-001 DS18B20 Temperature Sensor', 'Keyes', 2021, 5),
('KY-010 Photo Interrupter Module', 'Keyes', 2020, 2),
('KY-034 7-Color Flashing LED', 'Keyes', 2022, 0),
('ESP32 DevKit V1 CH340 (Micro-USB)', 'Espressif', 2023, 4),
('MB-102 Breadboard Power Supply', 'RobotDyn', 2019, 25),
('Active Buzzer Module 3-5V', 'Generic', 2024, 8);