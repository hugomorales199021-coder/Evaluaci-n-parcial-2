CREATE DATABASE IF NOT EXISTS escuela_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE escuela_db;

-- Tabla Estudiantes
CREATE TABLE Estudiantes (
    estudiante_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    grado VARCHAR(50) NOT NULL
);

-- Tabla Profesores
CREATE TABLE Profesores (
    profesor_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL
);

-- Tabla Asignaciones de Clases (Relación Estudiantes - Profesores)
CREATE TABLE Asignaciones (
    asignacion_id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    profesor_id INT NOT NULL,
    materia VARCHAR(100) NOT NULL,
    horario VARCHAR(50) NOT NULL,
    FOREIGN KEY (estudiante_id) REFERENCES Estudiantes(estudiante_id) ON DELETE CASCADE,
    FOREIGN KEY (profesor_id) REFERENCES Profesores(profesor_id) ON DELETE CASCADE
);
