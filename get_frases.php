<?php
/**
 * API para obtener todas las frases motivadoras
 * Retorna JSON con las frases
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    $pdo = getConnection();
    
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
        exit;
    }
    
    $stmt = $pdo->query("SELECT * FROM frases_motivadoras ORDER BY fecha_creacion DESC");
    $frases = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $frases
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener las frases: ' . $e->getMessage()
    ]);
}

