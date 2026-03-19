-- ============================================
-- Napoli Pizza — Databázová struktura
-- Spusťte tento SQL v phpMyAdmin nebo MySQL CLI
-- ============================================

-- Vytvoření databáze
CREATE DATABASE IF NOT EXISTS foodora_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE foodora_db;

-- Vytvoření tabulky objednávek
CREATE TABLE IF NOT EXISTS objednavky (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    jmeno       VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    telefon     VARCHAR(20)   NOT NULL,
    ulice       VARCHAR(200)  DEFAULT NULL,
    mesto       VARCHAR(100)  DEFAULT NULL,
    psc         VARCHAR(10)   DEFAULT NULL,
    jidlo       VARCHAR(100)  NOT NULL,
    doprava     VARCHAR(20)   NOT NULL DEFAULT 'Kuryr',
    pribor      ENUM('Ano','Ne') NOT NULL DEFAULT 'Ne',
    bezgluten   ENUM('Ano','Ne') NOT NULL DEFAULT 'Ne',
    poznamka    TEXT          DEFAULT NULL,
    celkem      INT           NOT NULL DEFAULT 0,
    vytvoreno   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Testovací data (volitelné)
INSERT INTO objednavky (jmeno, email, telefon, ulice, mesto, psc, jidlo, doprava, celkem) VALUES
  ('Petr Novák',    'petr@email.cz',   '+420 777 111 222', 'Náměstí Míru 5',  'Praha',    '11000', 'Margherita',          'Kuryr',  214),
  ('Jana Svobodová','jana@seznam.cz',  '+420 606 333 444', 'Dlouhá 22',        'Brno',     '60200', 'Quattro Formaggi',    'Osobne', 210),
  ('Tomáš Horák',  'tomas@gmail.com', '+420 732 555 666', 'Pražská 8',        'Olomouc',  '77900', 'Bacon & Cheese',      'Kuryr',  304);