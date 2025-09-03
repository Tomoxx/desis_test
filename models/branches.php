<?php
function getBranchesByWarehouse(PDO $pdo, int $warehouse_id): array
{
    $statement = $pdo->prepare("SELECT id, name FROM desis.branches WHERE warehouse_id = :warehouse_id");
    $statement->execute(['warehouse_id' => $warehouse_id]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
