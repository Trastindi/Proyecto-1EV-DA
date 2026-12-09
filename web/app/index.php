<?php
$cfg = require __DIR__ . '/config.php';
// Solo se atiende lo que llega a traves del balanceador (cabecera X-LB-Token)
if ($cfg['lb_token'] !== '' && !hash_equals($cfg['lb_token'], $_SERVER['HTTP_X_LB_TOKEN'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = mysqli_init();
    $db->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3); // fallar rapido si la BD no responde
    $db->real_connect($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['name']);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(503);
    error_log('DB: ' . $e->getMessage());
    exit('Servicio de datos no disponible.');
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Acciones (POST) -> redirect para evitar reenvios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $desc   = trim($_POST['descripcion'] ?? '');

    if ($accion === 'crear' && $nombre !== '') {
        $st = $db->prepare('INSERT INTO items (nombre, descripcion) VALUES (?, ?)');
        $st->bind_param('ss', $nombre, $desc);
        $st->execute();
    } elseif ($accion === 'actualizar' && $id > 0 && $nombre !== '') {
        $st = $db->prepare('UPDATE items SET nombre = ?, descripcion = ? WHERE id = ?');
        $st->bind_param('ssi', $nombre, $desc, $id);
        $st->execute();
    } elseif ($accion === 'borrar' && $id > 0) {
        $st = $db->prepare('DELETE FROM items WHERE id = ?');
        $st->bind_param('i', $id);
        $st->execute();
    }
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$editar = null;
if (isset($_GET['editar'])) {
    $st = $db->prepare('SELECT id, nombre, descripcion FROM items WHERE id = ?');
    $eid = (int)$_GET['editar'];
    $st->bind_param('i', $eid);
    $st->execute();
    $editar = $st->get_result()->fetch_assoc();
}
$items = $db->query('SELECT id, nombre, descripcion, creado FROM items ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>CRUD DAW26MER</title>
<style>
 body{font-family:sans-serif;max-width:800px;margin:2rem auto;padding:0 1rem}
 table{border-collapse:collapse;width:100%} td,th{border:1px solid #ccc;padding:.4rem;text-align:left}
 .nodo{background:#eef;padding:.5rem;border-radius:4px} form.inline{display:inline}
</style>
</head>
<body>
<h1>CRUD DAW26MER</h1>
<p class="nodo">Atendido por: <strong><?= h($cfg['node']) ?></strong></p>

<h2><?= $editar ? 'Editar elemento #' . h($editar['id']) : 'Nuevo elemento' ?></h2>
<form method="post">
  <input type="hidden" name="accion" value="<?= $editar ? 'actualizar' : 'crear' ?>">
  <?php if ($editar): ?><input type="hidden" name="id" value="<?= h($editar['id']) ?>"><?php endif; ?>
  <p><input name="nombre" placeholder="Nombre" required maxlength="100" value="<?= h($editar['nombre'] ?? '') ?>"></p>
  <p><textarea name="descripcion" placeholder="Descripción" rows="3" cols="40"><?= h($editar['descripcion'] ?? '') ?></textarea></p>
  <button type="submit"><?= $editar ? 'Guardar' : 'Crear' ?></button>
  <?php if ($editar): ?><a href="./">Cancelar</a><?php endif; ?>
</form>

<h2>Elementos</h2>
<table>
<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Creado</th><th>Acciones</th></tr>
<?php while ($r = $items->fetch_assoc()): ?>
<tr>
  <td><?= h($r['id']) ?></td><td><?= h($r['nombre']) ?></td>
  <td><?= h($r['descripcion']) ?></td><td><?= h($r['creado']) ?></td>
  <td>
    <a href="?editar=<?= (int)$r['id'] ?>">Editar</a>
    <form class="inline" method="post" onsubmit="return confirm('¿Borrar?')">
      <input type="hidden" name="accion" value="borrar">
      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <button type="submit">Borrar</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
