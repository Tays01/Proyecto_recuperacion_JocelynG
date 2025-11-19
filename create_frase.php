<?php
/**
 * API para crear una nueva frase motivadora
 * Recibe datos por POST y valida en backend
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Validación de datos
$frase = trim($_POST['frase'] ?? '');
$autor = trim($_POST['autor'] ?? 'Anónimo');
$categoria = trim($_POST['categoria'] ?? 'General');

// Validaciones
$errors = [];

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
    
    $stmt = $pdo->prepare("INSERT INTO frases_motivadoras (frase, autor, categoria) VALUES (?, ?, ?)");
    $stmt->execute([$frase, $autor, $categoria]);
    
    $id = $pdo->lastInsertId();
    
    // Obtener la frase creada
    $stmt = $pdo->prepare("SELECT * FROM frases_motivadoras WHERE id = ?");
    $stmt->execute([$id]);
    $nuevaFrase = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'message' => 'Frase creada exitosamente',
        'data' => $nuevaFrase
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al crear la frase: ' . $e->getMessage()
    ]);
}

