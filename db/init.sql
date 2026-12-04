-- Usuario de aplicacion restringido por IP (nunca '%').
--   10.19.8.11  nodo 2 (Linux/Apache)
--   10.19.8.130 nodo 3 (IIS)
--   10.19.8.1   origen que ve MariaDB cuando el IIS entra por el puerto publicado
-- El balanceador (10.19.8.10) no tiene usuario.
CREATE USER IF NOT EXISTS 'DAW26MER'@'10.19.8.11'  IDENTIFIED BY 'ChangeMe_DAW26MER';
CREATE USER IF NOT EXISTS 'DAW26MER'@'10.19.8.130' IDENTIFIED BY 'ChangeMe_DAW26MER';
CREATE USER IF NOT EXISTS 'DAW26MER'@'10.19.8.1'   IDENTIFIED BY 'ChangeMe_DAW26MER';
GRANT SELECT, INSERT, UPDATE, DELETE ON crud_daw26mer.* TO 'DAW26MER'@'10.19.8.11';
GRANT SELECT, INSERT, UPDATE, DELETE ON crud_daw26mer.* TO 'DAW26MER'@'10.19.8.130';
GRANT SELECT, INSERT, UPDATE, DELETE ON crud_daw26mer.* TO 'DAW26MER'@'10.19.8.1';

USE crud_daw26mer;
CREATE TABLE IF NOT EXISTS items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT,
  creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO items (nombre, descripcion) VALUES
  ('Elemento de prueba', 'Registro inicial creado por init.sql');
