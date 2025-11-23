<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 3) { header("Location: ../login.php"); exit; }
include "../db.php";

// Registrar pedido (camarero)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_order'])) {
    $cliente_id = intval($_POST['user_id']);
    $dish_id = intval($_POST['dish_id']);
    $qty = intval($_POST['quantity']);
    $waiter_id = $_SESSION['user_id'];

    $conexion->query("INSERT INTO orders (user_id, waiter_id, dish_id, quantity) VALUES ($cliente_id, $waiter_id, $dish_id, $qty)");
    header("Location: index.php");
    exit;
}

// Lista de platos y clientes (clientes son usuarios rol=4)
$platos = $conexion->query("SELECT * FROM dishes");
$clientes = $conexion->query("SELECT id, username FROM users WHERE role_id=4");
$misPedidos = $conexion->query("SELECT o.*, u.username as cliente, d.name as plato FROM orders o JOIN users u ON o.user_id=u.id JOIN dishes d ON o.dish_id=d.id WHERE o.waiter_id=".$_SESSION['user_id']." ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Camarero</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Bienvenido Camarero</h2>

    <div class="card p-3 mb-3">
      <h5>Registrar pedido</h5>
      <form method="POST" class="row g-2">
        <input type="hidden" name="create_order" value="1">
        <div class="col-md-3">
          <select name="user_id" class="form-select" required>
            <?php while($c=$clientes->fetch_assoc()): ?>
              <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['username']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select name="dish_id" class="form-select" required>
            <?php while($d=$platos->fetch_assoc()): ?>
              <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-1"><input name="quantity" type="number" class="form-control" value="1" min="1"></div>
        <div class="col-md-2"><button class="btn btn-success">Registrar</button></div>
      </form>
    </div>

    <h5>Mis pedidos</h5>
    <table class="table">
      <thead><tr><th>ID</th><th>Cliente</th><th>Plato</th><th>Cant</th><th>Estado</th><th>Fecha</th></tr></thead>
      <tbody>
        <?php while($p=$misPedidos->fetch_assoc()): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo htmlspecialchars($p['cliente']); ?></td>
          <td><?php echo htmlspecialchars($p['plato']); ?></td>
          <td><?php echo $p['quantity']; ?></td>
          <td><?php echo $p['status']; ?></td>
          <td><?php echo $p['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <a href="../logout.php" class="btn btn-link">Cerrar sesión</a>
  </div>
</body>
</html>
