<?php
/**
 * Configuración de conexión a la base de datos
 * Usa PDO con consultas preparadas para mayor seguridad
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'frases_motivadoras');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Obtiene una conexión PDO a la base de datos
 * @return PDO|null Retorna la conexión PDO o null en caso de error
 */
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión: " . $e->getMessage());
        return null;
    }
}

/**
 * Función auxiliar para mostrar errores de forma segura
 */
function handleError($message) {
    error_log($message);
    return ['success' => false, 'message' => 'Ha ocurrido un error. Por favor, intente nuevamente.'];
}

