<?php
/**
 * CRUD de Clientes - EstudioTes
 * Lista, agrega, edita y elimina clientes con PHP + MySQL (PDO).
 * Todas las consultas usan parámetros preparados contra inyección SQL.
 */
require 'conexion.php';

$mensaje = '';

// ---------- CREAR o ACTUALIZAR ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'] ?? '';
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $empresa  = trim($_POST['empresa'] ?? '');

    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = '⚠ Escribe un nombre y un correo válido.';
    } elseif ($id === '') {
        // INSERT: cliente nuevo
        $sql = $pdo->prepare(
            'INSERT INTO clientes (nombre, correo, telefono, empresa) VALUES (?, ?, ?, ?)'
        );
        $sql->execute([$nombre, $correo, $telefono, $empresa]);
        $mensaje = '✔ Cliente agregado.';
    } else {
        // UPDATE: editar cliente existente
        $sql = $pdo->prepare(
            'UPDATE clientes SET nombre = ?, correo = ?, telefono = ?, empresa = ? WHERE id = ?'
        );
        $sql->execute([$nombre, $correo, $telefono, $empresa, (int)$id]);
        $mensaje = '✔ Cliente actualizado.';
    }
}

// ---------- ELIMINAR ----------
if (isset($_GET['eliminar'])) {
    $sql = $pdo->prepare('DELETE FROM clientes WHERE id = ?');
    $sql->execute([(int)$_GET['eliminar']]);
    $mensaje = '✔ Cliente eliminado.';
}

// ---------- LEER (con buscador opcional) ----------
$buscar = trim($_GET['buscar'] ?? '');
if ($buscar !== '') {
    $sql = $pdo->prepare(
        'SELECT * FROM clientes WHERE nombre LIKE ? OR correo LIKE ? OR empresa LIKE ? ORDER BY nombre'
    );
    $sql->execute(["%$buscar%", "%$buscar%", "%$buscar%"]);
} else {
    $sql = $pdo->query('SELECT * FROM clientes ORDER BY nombre');
}
$clientes = $sql->fetchAll(PDO::FETCH_ASSOC);

// Si se pidió editar, cargamos ese cliente en el formulario
$editando = null;
if (isset($_GET['editar'])) {
    $sql = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
    $sql->execute([(int)$_GET['editar']]);
    $editando = $sql->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD de Clientes - EstudioTes</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 860px; margin: 30px auto; padding: 0 16px; color: #222; }
  h1 { font-size: 24px; }
  form { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 24px; }
  input { padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
  button { padding: 10px 18px; background: #2563eb; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: 10px; border-bottom: 1px solid #e5e5e5; text-align: left; }
  a { color: #2563eb; text-decoration: none; }
  .mensaje { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 10px; border-radius: 6px; }
</style>
</head>
<body>
<h1>Clientes - EstudioTes</h1>

<?php if ($mensaje): ?><p class="mensaje"><?= htmlspecialchars($mensaje) ?></p><?php endif; ?>

<!-- Formulario: sirve para agregar y para editar -->
<form method="post">
  <input type="hidden" name="id" value="<?= htmlspecialchars($editando['id'] ?? '') ?>">
  <input name="nombre"   placeholder="Nombre *"  required value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>">
  <input name="correo"   placeholder="Correo *" type="email" required value="<?= htmlspecialchars($editando['correo'] ?? '') ?>">
  <input name="telefono" placeholder="Teléfono" value="<?= htmlspecialchars($editando['telefono'] ?? '') ?>">
  <input name="empresa"  placeholder="Empresa"  value="<?= htmlspecialchars($editando['empresa'] ?? '') ?>">
  <button type="submit"><?= $editando ? 'Guardar cambios' : 'Agregar cliente' ?></button>
  <?php if ($editando): ?><a href="index.php">Cancelar edición</a><?php endif; ?>
</form>

<!-- Buscador -->
<form method="get" style="grid-template-columns: 1fr auto;">
  <input name="buscar" placeholder="Buscar por nombre, correo o empresa" value="<?= htmlspecialchars($buscar) ?>">
  <button type="submit">Buscar</button>
</form>

<table>
  <tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Empresa</th><th>Acciones</th></tr>
  <?php foreach ($clientes as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['nombre']) ?></td>
    <td><?= htmlspecialchars($c['correo']) ?></td>
    <td><?= htmlspecialchars($c['telefono']) ?></td>
    <td><?= htmlspecialchars($c['empresa']) ?></td>
    <td>
      <a href="?editar=<?= (int)$c['id'] ?>">Editar</a> ·
      <a href="?eliminar=<?= (int)$c['id'] ?>" onclick="return confirm('¿Eliminar a este cliente?')">Eliminar</a>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$clientes): ?><tr><td colspan="5">No hay clientes todavía.</td></tr><?php endif; ?>
</table>
</body>
</html>
