<?php
require_once 'db.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    try {
        $statement = $pdo->prepare("SELECT COUNT(*) FROM desis.products WHERE product_code = :code");
        $statement->bindParam(':code', $code);
        $statement->execute();
        $exists = $statement->fetchColumn();

        echo json_encode(['exists' => $exists > 0]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Error al verificar el codigo en la base de datos.']);
    }
} else {
    echo json_encode(['error' => 'No se recibio el codigo.']);
}
