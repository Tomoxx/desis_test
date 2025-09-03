<?php
header('Content-Type: application/json');

require_once 'db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'error' => 'Data inváli.']);
        exit;
    }

    $code = $data['code'] ?? '';
    $name = $data['name'] ?? '';
    $warehouse = $data['warehouse'] ?? null;
    $branch = $data['branch'] ?? null;
    $currency = $data['currency'] ?? null;
    $price = $data['price'] ?? null;
    $description = $data['description'] ?? '';
    $materials = $data['materials'] ?? [];

    // Insertar en products
    $statement = $pdo->prepare("INSERT INTO desis.products (product_code, product_name, warehouse_id, branch_id, currency_id, price, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $statement->execute([$code, $name, $warehouse, $branch, $currency, $price, $description]);

    // Insertar en product_material
    $product_id = $pdo->lastInsertId();
    $statementMaterial = $pdo->prepare("INSERT INTO desis.product_material (product_id, material_id) VALUES (?, ?)");
    foreach ($materials as $mat) {
        $statementMaterial->execute([$product_id, $mat]);
    }

    echo json_encode(['success' => true]);
    exit;
} catch (PDOException $error) {
    echo json_encode(['success' => false, 'error' => 'Error en el servidor: ' . $error->getMessage()]);
    exit;
} catch (Exception $error) {
    echo json_encode(['success' => false, 'error' => 'Error inesperado: ' . $error->getMessage()]);
    exit;
}
