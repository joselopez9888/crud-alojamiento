<!DOCTYPE html>
<html>
<head><title>Registro</title></head>
<body>
  <h1>Crear Cuenta</h1>
  <form action="register.php" method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>
    <br>
    <label>Email:</label>
    <input type="email" name="email" required>
    <br>
    <label>Contraseña:</label>
    <input type="password" name="password" required>
    <br>
    <button type="submit">Registrar</button>
  </form>
</body>
</html>
