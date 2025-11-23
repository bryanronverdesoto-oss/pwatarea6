<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 4) { header("Location: ../login.php"); exit; }
include "../db.php";

// Hacer pedido
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['place_order'])) {
    $user = $_SESSION['user_id'];
    $dish = intval($_POST['dish_id']);
    $qty = intval($_POST['quantity']);
    $conexion->query("INSERT INTO orders (user_id, dish_id, quantity) VALUES ($user, $dish, $qty)");
    header("Location: index.php");
    exit;
}

$platos = $conexion->query("SELECT * FROM dishes ORDER BY created_at DESC");
$historial = $conexion->query("SELECT o.*, d.name as plato FROM orders o JOIN dishes d ON o.dish_id=d.id WHERE o.user_id=".$_SESSION['user_id']." ORDER BY o.created_at DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Cliente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Bienvenido Cliente</h2>

    <h5>Menú</h5>
    <div class="row">
      <?php while($p=$platos->fetch_assoc()): ?>
      <div class="col-md-4">
        <div class="card mb-3 p-2">
          <h5><?php echo htmlspecialchars($p['name']); ?></h5>
          <p><?php echo htmlspecialchars($p['description']); ?></p>
          <p><strong>$ <?php echo number_format($p['price'],2); ?></strong></p>
          <form method="POST" class="d-flex">
            <input type="hidden" name="place_order" value="1">
            <input type="hidden" name="dish_id" value="<?php echo $p['id']; ?>">
            <input type="number" name="quantity" value="1" class="form-control me-2" style="width:85px">
            <button class="btn btn-primary">Pedir</button>
          </form>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

    <h5>Historial y estado de pedidos</h5>
    <table class="table">
      <thead><tr><th>ID</th><th>Plato</th><th>Cant</th><th>Estado</th><th>Fecha</th></tr></thead>
      <tbody>
        <?php while($h=$historial->fetch_assoc()): ?>
        <tr>
          <td><?php echo $h['id']; ?></td>
          <td><?php echo htmlspecialchars($h['plato']); ?></td>
          <td><?php echo $h['quantity']; ?></td>
          <td><?php echo $h['status']; ?></td>
          <td><?php echo $h['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <a href="../logout.php" class="btn btn-link">Cerrar sesión</a>
  </div>
</body>
</html>
