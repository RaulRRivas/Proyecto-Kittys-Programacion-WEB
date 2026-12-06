-- Base de datos para Unidad 2: Proyecto Kittys (Programacion del lado del servidor)
-- Compatible con SQL Server 2022 / SQL Server Management Studio (SSMS)

IF DB_ID('ProyectoKittysDB') IS NULL
BEGIN
    CREATE DATABASE ProyectoKittysDB;
END
GO

USE ProyectoKittysDB;
GO

IF OBJECT_ID('dbo.pagos', 'U') IS NOT NULL DROP TABLE dbo.pagos;
IF OBJECT_ID('dbo.registros', 'U') IS NOT NULL DROP TABLE dbo.registros;
IF OBJECT_ID('dbo.productos_cuotas', 'U') IS NOT NULL DROP TABLE dbo.productos_cuotas;
GO

CREATE TABLE dbo.productos_cuotas (
    id_producto INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    tipo_perfil VARCHAR(40) NOT NULL, -- 'participante', 'ponente', 'producto'
    precio DECIMAL(10,2) NOT NULL,
    cupo_disponible INT NOT NULL DEFAULT 30,
    ventas_realizadas INT NOT NULL DEFAULT 0,
    descripcion VARCHAR(255) NULL
);
GO

CREATE TABLE dbo.registros (
    id_registro INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    rol VARCHAR(30) NOT NULL, -- 'participante' o 'ponente'
    institucion VARCHAR(150) NULL,
    asistencia VARCHAR(30) NULL,
    titulo_ponencia VARCHAR(180) NULL,
    area_tematica VARCHAR(100) NULL,
    resumen VARCHAR(500) NULL,
    fecha_registro DATETIME NOT NULL DEFAULT GETDATE()
);
GO

CREATE TABLE dbo.pagos (
    id_pago INT IDENTITY(1,1) PRIMARY KEY,
    folio VARCHAR(40) NOT NULL UNIQUE,
    id_producto INT NOT NULL,
    nombre_cliente VARCHAR(120) NOT NULL,
    rol_cliente VARCHAR(30) NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    metodo_pago VARCHAR(40) NOT NULL DEFAULT 'PayPal',
    fecha_pago DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_pagos_producto FOREIGN KEY (id_producto) REFERENCES dbo.productos_cuotas(id_producto)
);
GO

INSERT INTO dbo.productos_cuotas (nombre, tipo_perfil, precio, cupo_disponible, ventas_realizadas, descripcion)
VALUES
('Pase Jugador - Temporada y Clinicas', 'participante', 850.00, 40, 12, 'Acceso a clinicas en cancha, partidos de fogueo y credencial de jugador.'),
('Acreditacion Coach / Ponente', 'ponente', 450.00, 15, 4, 'Registro para impartir clinica tecnica, material y constancia.'),
('Jersey Oficial Kittys Edicion Rosa/Negro', 'producto', 650.00, 25, 8, 'Jersey de entrenamiento oficial de la academia.');
GO
