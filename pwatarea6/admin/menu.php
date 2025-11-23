<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) { header("Location: ../login.php"); exit; }
include "../db.php";

// Crear plato
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    $name = $conexion->real_escape_string($_POST['name']);
    $desc = $conexion->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $cat = $conexion->real_escape_string($_POST['category']);

    $conexion->query("INSERT INTO dishes (name, description, price, category) VALUES ('$name', '$desc', $price, '$cat')");
    header("Location: menu.php");
    exit;
}

// Editar plato
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = intval($_POST['id']);
    $name = $conexion->real_escape_string($_POST['name']);
    $desc = $conexion->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $cat = $conexion->real_escape_string($_POST['category']);

    $conexion->query("UPDATE dishes SET name='$name', description='$desc', price=$price, category='$cat' WHERE id=$id");
    header("Location: menu.php");
    exit;
}

// Eliminar
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conexion->query("DELETE FROM dishes WHERE id=$id");
    header("Location: menu.php");
    exit;
}

// Obtener lista
$result = $conexion->query("SELECT * FROM dishes ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - Menú</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Administrar Menú</h2>

    <!-- Form crear -->
    <div class="card mb-3 p-3">
      <form method="POST" class="row g-2">
        <input type="hidden" name="action" value="create">
        <div class="col-md-4"><input name="name" class="form-control" placeholder="Nombre" required></div>
        <div class="col-md-4"><input name="category" class="form-control" placeholder="Categoría"></div>
        <div class="col-md-2"><input name="price" type="number" step="0.01" class="form-control" placeholder="Precio" required></div>
        <div class="col-md-12"><textarea name="description" class="form-control" placeholder="Descripción"></textarea></div>
        <div class="col-md-2"><button class="btn btn-success w-100">Crear plato</button></div>
      </form>
    </div>

    <!-- Lista -->
    <table class="table table-striped">
      <thead><tr><th>Nombre</th><th>Cat</th><th>Precio</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['category']); ?></td>
          <td><?php echo number_format($row['price'],2); ?></td>
          <td>
            <!-- Editar inline (modal simple con GET) -->
            <a href="menu.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
            <a href="menu.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Eliminar</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php
    // Si pide editar, mostramos form
    if (isset($_GET['edit'])) {
      $id = intval($_GET['edit']);
      $r = $conexion->query("SELECT * FROM dishes WHERE id=$id")->fetch_assoc();
      if ($r) {
    ?>
    <div class="card p-3 mt-3">
      <h5>Editar plato</h5>
      <form method="POST" class="row g-2">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
        <div class="col-md-4"><input name="name" value="<?php echo htmlspecialchars($r['name']); ?>" class="form-control" required></div>
        <div class="col-md-4"><input name="category" value="<?php echo htmlspecialchars($r['category']); ?>" class="form-control"></div>
        <div class="col-md-2"><input name="price" type="number" step="0.01" value="<?php echo $r['price']; ?>" class="form-control" required></div>
        <div class="col-md-12"><textarea name="description" class="form-control"><?php echo htmlspecialchars($r['description']); ?></textarea></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Guardar</button></div>
      </form>
    </div>
    <?php
      }
    }
    ?>

    <a href="../logout.php" class="btn btn-link mt-3">Cerrar sesión</a>
  </div>
</body>
</html>
