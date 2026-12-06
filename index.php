<?php
require_once __DIR__ . '/config/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Proyecto Kittys - Programacion del lado del servidor</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="banner">
      <h1>Academia de Voleibol <span>Kittys</span></h1>
      <p>Plataforma conectada a PHP, sesiones (<code>$_SESSION</code>) y SQL Server 2022 para registro, pagos con PayPal, recibos en PDF y panel de administracion.</p>
      <p><strong>Fechas:</strong> 15 al 18 de octubre de 2026 &nbsp;|&nbsp; <strong>Sede:</strong> Kittys Arena, Torreon, Coahuila</p>
      <div class="acciones-banner">
        <a href="registro.php" class="boton">Ir a Registro</a>
        <a href="pagos.php" class="boton-secundario">Pagar con PayPal</a>
        <a href="admin.php" class="boton-secundario">Vista Administrador</a>
        <span class="img-paypal" style="color:#111111; font-weight:bold;">PayPal</span>
      </div>
    </section>

    <section class="titulo-seccion">
      <h2>Cuotas y Productos Activos</h2>
      <p>Consulta cupo disponible y ventas acumuladas desde sesion / SQL Server 2022.</p>
    </section>

    <section class="grid-3">
      <?php foreach ($_SESSION['productos_cuotas'] as $item): ?>
        <article class="tarjeta">
          <span class="etiqueta">Perfil: <?= h($item['rol']) ?></span>
          <h3><?= h($item['nombre']) ?></h3>
          <p><?= h($item['descripcion']) ?></p>
          <p><strong>Precio:</strong> $<?= number_format($item['precio'], 2) ?> MXN</p>
          <p><strong>Cupo disponible:</strong> <?= (int)$item['cupo'] ?> &nbsp;|&nbsp; <strong>Ventas:</strong> <?= (int)$item['ventas'] ?></p>
          <a href="pagos.php?producto=<?= (int)$item['id'] ?>" class="boton">Seleccionar en Pagos</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
