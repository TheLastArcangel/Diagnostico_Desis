<?php
require_once "conexion.php";

function obtener_monedas(PDO $pdo) {
    
    $monedas = [];
    
    try {
        
        $stmt = $pdo->prepare("SELECT id, nombre FROM monedas"); 
        $stmt->execute();
        $monedas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Manejo de error específico para la consulta
        error_log("Error al obtener las monedas: " . $e->getMessage());
        return []; // Devuelve un array vacío en caso de error
    }
    
    return $monedas;
}

function imprimir_monedas(PDO $pdo) {
    $monedas = obtener_monedas($pdo);
    
    foreach ($monedas as $moneda) {
        echo '<option value="' . htmlspecialchars($moneda['id']) . '">';
        echo htmlspecialchars($moneda['nombre']);
        echo '</option>';
    }
}

?>