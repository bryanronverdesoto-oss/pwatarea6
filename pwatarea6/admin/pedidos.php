<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) { header("Location: ../login.php"); exit; }
include "../db.php";

// Cambiar estado desde admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    $id = intval($_POST['order_id']);
    $status = $conexion->real_escape_string($_POST['status']);
    $conexion->query("UPDATE orders SET status='$status' WHERE id=$id");
    header("Location: pedidos.php");
    exit;
}

// Obtener pedidos con info
$pedidos = $conexion->query(
  "SELECT o.*, u.username as cliente, d.name as plato, w.username as waiter
   FROM orders o
   JOIN users u ON o.user_id = u.id
   JOIN dishes d ON o.dish_id = d.id
   LEFT JOIN users w ON o.waiter_id = w.id
   ORDER BY o.created_at DESC"
);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - Pedidos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Monitor de Pedidos</h2>
    <table class="table table-striped">
      <thead><tr><th>ID</th><th>Cliente</th><th>Plato</th><th>Cant</th><th>Mesero</th><th>Estado</th><th>Fecha</th><th>Acción</th></tr></thead>
      <tbody>
        <?php while($p = $pedidos->fetch_assoc()): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo htmlspecialchars($p['cliente']); ?></td>
          <td><?php echo htmlspecialchars($p['plato']); ?></td>
          <td><?php echo $p['quantity']; ?></td>
          <td><?php echo htmlspecialchars($p['waiter'] ?? '-'); ?></td>
          <td><?php echo $p['status']; ?></td>
          <td><?php echo $p['created_at']; ?></td>
          <td>
            <form method="POST" style="display:inline-block">
              <input type="hidden" name="order_id" value="<?php echo $p['id']; ?>">
              <select name="status" class="form-select form-select-sm d-inline-block" style="width:120px">
                <option <?php if($p['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option <?php if($p['status']=='Preparing') echo 'selected'; ?>>Preparing</option>
                <option <?php if($p['status']=='Ready') echo 'selected'; ?>>Ready</option>
                <option <?php if($p['status']=='Served') echo 'selected'; ?>>Served</option>
              </select>
              <button name="change_status" class="btn btn-sm btn-primary">Cambiar</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <a href="../logout.php" class="btn btn-link">Cerrar sesión</a>
  </div>
</body>
</html>
