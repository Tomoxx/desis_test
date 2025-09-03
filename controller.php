<?php
require_once 'db.php';
require_once 'models/warehouses.php';
require_once 'models/branches.php';
require_once 'models/currencies.php';

$warehouses = getWarehouses($pdo);
$currencies = getCurrencies($pdo);

$branches = [];
