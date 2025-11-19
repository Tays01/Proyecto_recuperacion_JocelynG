<?php
/**
 * API para eliminar una frase motivadora
 * Recibe el ID por POST
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Validación de datos
$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo = getConnection();
    
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
        exit;
    }
    
    // Verificar que la frase existe
    $stmt = $pdo->prepare("SELECT id FROM frases_motivadoras WHERE id = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'La frase no existe']);
        exit;
    }
    
    // Eliminar la frase
    $stmt = $pdo->prepare("DELETE FROM frases_motivadoras WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Frase eliminada exitosamente'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al eliminar la frase: ' . $e->getMessage()
    ]);
}

