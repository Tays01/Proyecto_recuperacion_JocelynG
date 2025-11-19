<?php
/**
 * API para actualizar una frase motivadora existente
 * Recibe datos por POST y valida en backend
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Validación de datos
$id = intval($_POST['id'] ?? 0);
$frase = trim($_POST['frase'] ?? '');
$autor = trim($_POST['autor'] ?? 'Anónimo');
$categoria = trim($_POST['categoria'] ?? 'General');

// Validaciones
$errors = [];

if ($id <= 0) {
    $errors[] = 'ID inválido';
}

if (empty($frase)) {
    $errors[] = 'La frase es obligatoria';
} elseif (strlen($frase) < 5) {
    $errors[] = 'La frase debe tener al menos 5 caracteres';
} elseif (strlen($frase) > 500) {
    $errors[] = 'La frase no puede exceder 500 caracteres';
}

if (strlen($autor) > 100) {
    $errors[] = 'El nombre del autor no puede exceder 100 caracteres';
}

if (strlen($categoria) > 50) {
    $errors[] = 'La categoría no puede exceder 50 caracteres';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode('. ', $errors)
    ]);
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
    
    // Actualizar la frase
    $stmt = $pdo->prepare("UPDATE frases_motivadoras SET frase = ?, autor = ?, categoria = ? WHERE id = ?");
    $stmt->execute([$frase, $autor, $categoria, $id]);
    
    // Obtener la frase actualizada
    $stmt = $pdo->prepare("SELECT * FROM frases_motivadoras WHERE id = ?");
    $stmt->execute([$id]);
    $fraseActualizada = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'message' => 'Frase actualizada exitosamente',
        'data' => $fraseActualizada
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al actualizar la frase: ' . $e->getMessage()
    ]);
}

