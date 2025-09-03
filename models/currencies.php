<?php
function getCurrencies(PDO $pdo): array
{
    $statement = $pdo->query("SELECT id, name FROM desis.currencies");
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
