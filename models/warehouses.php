<?php
function getWarehouses(PDO $pdo): array
{
    $statement = $pdo->query("SELECT id, name FROM desis.warehouses");
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
