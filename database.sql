-- Base de datos para Generador de Frases Motivadoras
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS frases_motivadoras CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE frases_motivadoras;

-- Tabla principal: frases_motivadoras
CREATE TABLE IF NOT EXISTS frases_motivadoras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    frase TEXT NOT NULL,
    autor VARCHAR(100) DEFAULT 'Anónimo',
    categoria VARCHAR(50) DEFAULT 'General',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_categoria (categoria),
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar algunas frases de ejemplo
INSERT INTO frases_motivadoras (frase, autor, categoria) VALUES
('El único modo de hacer un gran trabajo es amar lo que haces.', 'Steve Jobs', 'Trabajo'),
('La vida es lo que pasa mientras estás ocupado haciendo otros planes.', 'John Lennon', 'Vida'),
('No cuentes los días, haz que los días cuenten.', 'Muhammad Ali', 'Motivación'),
('El éxito es la suma de pequeños esfuerzos repetidos día tras día.', 'Robert Collier', 'Éxito'),
('Cree en ti mismo y todo será posible.', 'Anónimo', 'Motivación'),
('La única forma de hacer un gran trabajo es amar lo que haces.', 'Steve Jobs', 'Trabajo'),
('El futuro pertenece a quienes creen en la belleza de sus sueños.', 'Eleanor Roosevelt', 'Sueños'),
('No te rindas, el principio siempre es lo más difícil.', 'Tatys Meza', 'Perseverancia');

