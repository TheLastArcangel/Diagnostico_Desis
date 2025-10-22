<?php
require_once "conexion.php";

$codigo = $_GET['codigo'] ?? '';

if ($codigo === '') {
    echo json_encode(['error' => 'Código vacío']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM productos WHERE codigo = :codigo");
    $stmt->execute([':codigo' => $codigo]);
    $existe = $stmt->fetchColumn() > 0;

    echo json_encode(['existe' => $existe]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>