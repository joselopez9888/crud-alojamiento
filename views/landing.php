<?php
// $alojamientos debe venir pasado desde el controlador o la página pública
?>
<!DOCTYPE html>
<html>
<head>
  <title>Landing - Alojamientos</title>
</head>
<body>
  <h1>Alojamientos disponibles</h1>
  <div class="lista">
    <?php foreach ($alojamientos as $a): ?>
      <div class="card">
        <h2><?php echo htmlspecialchars($a['nombre']); ?></h2>
        <p><?php echo htmlspecialchars($a['descripcion']); ?></p>
        <p>Precio: <?php echo htmlspecialchars($a['precio']); ?></p>
        <?php if (!empty($a['imagen'])): ?>
          <img src="assets/images/<?php echo htmlspecialchars($a['imagen']); ?>" alt="Imagen">
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>
