<!DOCTYPE html>
<html>
<head><title>Dashboard Usuario</title></head>
<body>
  <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></h1>
  <a href="logout.php">Cerrar sesión</a>

  <h2>Tus alojamientos seleccionados</h2>
  <ul>
  <?php foreach ($alojamientosUsuario as $a): ?>
    <li>
      <?php echo htmlspecialchars($a['nombre']); ?>
      <form action="dashboard.php" method="POST" style="display:inline;">
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="alojamiento_id" value="<?php echo $a['id']; ?>">
        <button type="submit">Eliminar</button>
      </form>
    </li>
  <?php endforeach; ?>
  </ul>

  <h2>Agregar nuevos alojamientos</h2>
  <ul>
  <?php foreach ($alojamientos as $a): ?>
    <li>
      <?php echo htmlspecialchars($a['nombre']); ?>
      <form action="dashboard.php" method="POST" style="display:inline;">
        <input type="hidden" name="accion" value="agregar">
        <input type="hidden" name="alojamiento_id" value="<?php echo $a['id']; ?>">
        <button type="submit">Agregar</button>
      </form>
    </li>
  <?php endforeach; ?>
  </ul>
</body>
</html>
