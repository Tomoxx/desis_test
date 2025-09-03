<?php
require_once 'php/db.php';

// Queries
$statement = $pdo->query("SELECT id, name FROM desis.warehouses");
$warehouses = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->query("SELECT id, name, warehouse_id FROM desis.branches");
$branches = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->query("SELECT id, name FROM desis.currencies");
$currencies = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->query("SELECT id, name FROM desis.materials");
$materials = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Formulario de Producto</title>
  <link rel="stylesheet" href="styles/style.css" />
</head>

<body>

  <div class="form-container">
    <h1>Formulario de Producto</h1>
    <form id="formProduct">
      <div class="row">
        <div class="form-group">
          <label for="code">Código</label>
          <input type="text" id="code" name="code" />
        </div>
        <div class="form-group">
          <label for="name">Nombre</label>
          <input type="text" id="name" name="name" />
        </div>
      </div>
      <div class="row">
        <div class="form-group">
          <label for="warehouse">Bodega</label>
          <select id="warehouse" name="warehouse">
            <option value=""></option>
            <?php foreach ($warehouses as $warehouse): ?>
              <option value="<?= htmlspecialchars($warehouse['id']) ?>">
                <?= htmlspecialchars($warehouse['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="branch">Sucursal</label>
          <select id="branch" name="branch" disabled>
            <option value=""></option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="form-group">
          <label for="currency">Moneda</label>
          <select id="currency" name="currency">
            <option value=""></option>
            <?php foreach ($currencies as $currency): ?>
              <option value="<?= htmlspecialchars($currency['id']) ?>">
                <?= htmlspecialchars($currency['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="price">Precio</label>
          <input type="text" id="price" name="price" />
        </div>
      </div>
      <div class="form-group">
        <label>Material del Producto</label>
        <div class="checkbox-group">
          <?php foreach ($materials as $material): ?>
            <label>
              <input type="checkbox" name="materials[]" value="<?= htmlspecialchars($material['id']) ?>" />
              <?= htmlspecialchars($material['name']) ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="form-group description-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="4"></textarea>
      </div>
      <div class="center">
        <button type="submit" id="saveButton">Guardar Producto</button>
      </div>
    </form>
  </div>

  <script>
    window.branchesData = <?= json_encode($branches) ?>;
  </script>
  <script src="js/branches.js"></script>
  <script src="js/validations.js"></script>
  <script src="js/api.js"></script>
  <script src="js/app.js"></script>
</body>

</html>