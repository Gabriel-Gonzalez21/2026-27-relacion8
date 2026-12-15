CREATE DATABASE IF NOT EXISTS practica9
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish2_ci;

USE practica9;

CREATE TABLE IF NOT EXISTS usuarios (
  cod_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nick VARCHAR(50) NOT NULL,
  nombre VARCHAR(50) NOT NULL DEFAULT '',
  nif VARCHAR(10) NOT NULL DEFAULT '',
  direccion VARCHAR(50) NOT NULL DEFAULT '',
  poblacion VARCHAR(30) NOT NULL DEFAULT '',
  provincia VARCHAR(30) NOT NULL DEFAULT '',
  cp VARCHAR(5) NOT NULL DEFAULT '00000',
  fecha_nacimiento DATE NULL,
  borrado TINYINT(1) NOT NULL DEFAULT 0,
  foto VARCHAR(50) NOT NULL DEFAULT '',
  PRIMARY KEY (cod_usuario),
  UNIQUE KEY uq_usuarios_nick (nick)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_spanish2_ci;

CREATE TABLE IF NOT EXISTS acl_roles (
  cod_acl_role INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(30) NOT NULL,
  perm1 TINYINT(1) NOT NULL DEFAULT 0,
  perm2 TINYINT(1) NOT NULL DEFAULT 0,
  perm3 TINYINT(1) NOT NULL DEFAULT 0,
  perm4 TINYINT(1) NOT NULL DEFAULT 0,
  perm5 TINYINT(1) NOT NULL DEFAULT 0,
  perm6 TINYINT(1) NOT NULL DEFAULT 0,
  perm7 TINYINT(1) NOT NULL DEFAULT 0,
  perm8 TINYINT(1) NOT NULL DEFAULT 0,
  perm9 TINYINT(1) NOT NULL DEFAULT 0,
  perm10 TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (cod_acl_role),
  UNIQUE KEY uq_acl_roles_nombre (nombre)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_spanish2_ci;

CREATE TABLE IF NOT EXISTS acl_usuarios (
  cod_acl_usuario INT NOT NULL AUTO_INCREMENT,
  nick VARCHAR(50) NOT NULL,
  nombre VARCHAR(50) NOT NULL DEFAULT '',
  contrasenia VARCHAR(64) NOT NULL,
  cod_acl_role INT NOT NULL,
  borrado TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (cod_acl_usuario),
  UNIQUE KEY uq_acl_usuarios_nick (nick),
  KEY fk_acl_usuarios_role (cod_acl_role),
  CONSTRAINT fk_acl_usuarios_role
    FOREIGN KEY (cod_acl_role) REFERENCES acl_roles (cod_acl_role)
    ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_spanish2_ci;

INSERT INTO acl_roles
  (nombre, perm1, perm2, perm3, perm4, perm5, perm6, perm7, perm8, perm9, perm10)
VALUES
  ('normales', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0),
  ('administradores', 1, 1, 1, 0, 0, 0, 0, 0, 0, 0)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO acl_usuarios
  (nick, nombre, contrasenia, cod_acl_role, borrado)
SELECT 'administrador', 'Administrador', 'd033e22ae348aeb5660fc2140aec35850c4da997',
       cod_acl_role, 0
FROM acl_roles
WHERE nombre = 'administradores'
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO acl_usuarios
  (nick, nombre, contrasenia, cod_acl_role, borrado)
SELECT 'alumno', 'Alumno', '5db666db9ad3533dfccc02c559f493ecfe8c76d4',
       cod_acl_role, 0
FROM acl_roles
WHERE nombre = 'normales'
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO usuarios
  (nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento, borrado, foto)
VALUES
  ('administrador', 'Administrador', '', '', '', '', '00000', NULL, 0, ''),
  ('alumno', 'Alumno', '', '', '', '', '00000', NULL, 0, '')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);
