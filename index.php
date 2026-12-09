<?php
// Pagina principal del lado del servidor: banner, slider interactivo y cuotas/productos en sesion o MySQL (proyecto_kittys_db)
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
      <p>Pagina dedicada a la academia kittys aqui podras inscribirte ya seas alumno o coach.</p>
      <p><strong>Fecha de inicio del ciclo:</strong> 15 de enero al 18 de agosto del 2027 &nbsp;|&nbsp; <strong>Sede:</strong> YMCA, Torreon, Coahuila</p>
      <div class="acciones-banner">
        <a href="registro.php" class="boton">Ir a Registro</a>
        <a href="pagos.php" class="boton-secundario">Pagar con PayPal</a>
        <a href="equipo.php" class="boton-secundario">Equipo Oficial</a>
        <a href="admin.php" class="boton-secundario">Vista Administrador</a>
        <span class="badge-paypal">PayPal</span>
      </div>
    </section>

    <!-- slider para recorrer avisos del ciclo, alineacion y pagos con api de paypal -->
    <section class="slider-kittys" aria-label="Slider de la Academia Kittys">
      <div class="slider-diapositiva activa">
        <span class="etiqueta">Ciclo 2027</span>
        <h3>Inscripciones abiertas en YMCA Torreon</h3>
        <p>Del 15 de enero al 18 de agosto del 2027. Entrenamientos, clinicas y partidos de fogueo para alumnos y coachs.</p>
      </div>
      <div class="slider-diapositiva">
        <span class="etiqueta">Alineacion Oficial</span>
        <h3>Conoce al equipo Kittys en la cancha</h3>
        <p>Checa la rotacion delantera y zaguera con dorsales, posiciones y fotos en la pestana de Equipo Oficial.</p>
      </div>
      <div class="slider-diapositiva">
        <span class="etiqueta">Pagos y API PayPal</span>
        <h3>Simula tu compra con cuenta de empresa PayPal</h3>
        <p>Configura cuenta de empresa Sandbox/API, aprueba la orden, actualiza cupos/ventas y descarga tu recibo en PDF.</p>
      </div>
      <div class="slider-controles">
        <div style="display:flex; gap:8px;">
          <button type="button" id="btn-slide-prev" class="boton-secundario">Anterior</button>
          <button type="button" id="btn-slide-next" class="boton-secundario">Siguiente</button>
        </div>
        <div id="slider-puntos" class="slider-puntos"></div>
      </div>
    </section>

    <section class="titulo-seccion">
      <h2>Cuotas y Productos Activos</h2>
      <p>Consulta cupo disponible y ventas acumuladas sincronizados con sesion y MySQL (proyecto_kittys_db).</p>
    </section>

    <section class="grid-3">
      <?php foreach ($_SESSION['productos_cuotas'] as $item): ?>
        <article class="tarjeta">
          <span class="etiqueta">Perfil: <?= h($item['rol']) ?></span>
          <h3><?= h($item['nombre']) ?></h3>
          <p><?= h($item['descripcion']) ?></p>
          <p><strong>Precio:</strong> $<?= number_format((float)$item['precio'], 2) ?> MXN</p>
          <p><strong>Cupo disponible:</strong> <?= (int)$item['cupo'] ?> &nbsp;|&nbsp; <strong>Ventas:</strong> <?= (int)$item['ventas'] ?></p>
          <a href="pagos.php?producto=<?= (int)$item['id'] ?>" class="boton">Seleccionar en Pagos</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
