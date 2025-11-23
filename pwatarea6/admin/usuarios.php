<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) { header("Location: ../login.php"); exit; }
include "../db.php";

// Crear usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='create') {
    $name = $conexion->real_escape_string($_POST['username']);
    $email = $conexion->real_escape_string($_POST['email']);
    $pass = $conexion->real_escape_string($_POST['password']); // en producción usar password_hash
    $role = intval($_POST['role_id']);

    $conexion->query("INSERT INTO users (username, email, password, role_id) VALUES ('$name','$email','$pass',$role)");
    header("Location: usuarios.php");
    exit;
}

// Editar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='edit') {
    $id = intval($_POST['id']);
    $name = $conexion->real_escape_string($_POST['username']);
    $email = $conexion->real_escape_string($_POST['email']);
    $role = intval($_POST['role_id']);
    if (!empty($_POST['password'])) {
      $pass = $conexion->real_escape_string($_POST['password']);
      $conexion->query("UPDATE users SET username='$name', email='$email', password='$pass', role_id=$role WHERE id=$id");
    } else {
      $conexion->query("UPDATE users SET username='$name', email='$email', role_id=$role WHERE id=$id");
    }
    header("Location: usuarios.php");
    exit;
}

// Eliminar
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conexion->query("DELETE FROM users WHERE id=$id");
    header("Location: usuarios.php");
    exit;
}

// Datos
$users = $conexion->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id=r.id ORDER BY u.id");
$roles = $conexion->query("SELECT * FROM roles");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Administrar Usuarios</h2>

    <div class="card p-3 mb-3">
      <form method="POST" class="row g-2">
        <input type="hidden" name="action" value="create">
        <div class="col-md-3"><input name="username" class="form-control" placeholder="Nombre" required></div>
        <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
        <div class="col-md-2"><input name="password" type="text" class="form-control" placeholder="Contraseña" required></div>
        <div class="col-md-2">
          <select name="role_id" class="form-select">
            <?php while($r = $roles->fetch_assoc()): ?>
              <option value="<?php echo $r['id']; ?>"><?php echo $r['name']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-2"><button class="btn btn-success w-100">Crear usuario</button></div>
      </form>
    </div>

    <table class="table table-bordered">
      <thead><tr><th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php while($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?php echo $u['id']; ?></td>
          <td><?php echo htmlspecialchars($u['username']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><?php echo htmlspecialchars($u['role_name']); ?></td>
          <td>
            <a href="usuarios.php?edit=<?php echo $u['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
            <a href="usuarios.php?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Eliminar</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php
    if (isset($_GET['edit'])) {
      $id = intval($_GET['edit']);
      $us = $conexion->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
      $roles2 = $conexion->query("SELECT * FROM roles");
      if ($us) {
    ?>
    <div class="card p-3 mt-3">
      <h5>Editar usuario</h5>
      <form method="POST" class="row g-2">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $us['id']; ?>">
        <div class="col-md-3"><input name="username" value="<?php echo htmlspecialchars($us['username']); ?>" class="form-control" required></div>
        <div class="col-md-3"><input name="email" value="<?php echo htmlspecialchars($us['email']); ?>" class="form-control" required></div>
        <div class="col-md-2"><input name="password" type="text" class="form-control" placeholder="Cambiar contraseña (dejar vacío si no)"></div>
        <div class="col-md-2">
          <select name="role_id" class="form-select">
            <?php while($r2 = $roles2->fetch_assoc()): ?>
              <option value="<?php echo $r2['id']; ?>" <?php if($r2['id']==$us['role_id']) echo 'selected'; ?>><?php echo $r2['name']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>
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
