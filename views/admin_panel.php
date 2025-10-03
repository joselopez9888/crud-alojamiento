<!DOCTYPE html>
<html>
<head><title>Panel Admin</title></head>
<body>
  <h1>Panel Administrador</h1>
  <a href="logout.php">Cerrar sesión</a>

  <h2>Crear nuevo alojamiento</h2>
  <form action="admin.php" method="POST" enctype="multipart/form-data">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br>
    <label>Descripción:</label>
    <textarea name="descripcion"></textarea><br>
    <label>Imagen (nombre de archivo):</label>
    <input type="text" name="imagen"><br>
    <label>Precio:</label>
    <input type="number" name="precio" step="0.01"><br>
    <button type="submit">Crear</button>
  </form>
</body>
</html>
