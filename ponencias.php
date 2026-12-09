<?php
// Listado y detalle de ponencias y clinicas en PHP
require_once __DIR__ . '/config/conexion.php';

$ponencias = [
    1 => [
        'titulo' => 'Defensa de campo y cobertura',
        'ponente' => 'Coach Laura Mendez',
        'horario' => 'Jueves 09:00 hrs',
        'area' => 'Defensa',
        'resumen' => 'Posicionamiento, lectura de remate y cobertura ofensiva para jugadores y equipos.'
    ],
    2 => [
        'titulo' => 'Armado y distribucion ofensiva',
        'ponente' => 'Coach Roberto Salgado',
        'horario' => 'Viernes 10:00 hrs',
        'area' => 'Armado',
        'resumen' => 'Toma de decisiones del acomodador y coordinacion con atacantes por las bandas y centro.'
    ],
    3 => [
        'titulo' => 'Remate y bloqueo en red',
        'ponente' => 'Coach Andres Dominguez',
        'horario' => 'Viernes 16:30 hrs',
        'area' => 'Ataque y bloqueo',
        'resumen' => 'Carrera de aproximacion, salto, golpeo y desplazamiento lateral en bloqueo.'
    ]
];

$idSel = isset($_GET['id']) && isset($ponencias[(int)$_GET['id']]) ? (int)$_GET['id'] : 1;
$actual = $ponencias[$idSel];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ponencias - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Ponencias y Clinicas</h1>
      <p>Selecciona una ponencia para ver su detalle desde PHP.</p>
    </section>

    <section class="grid-2">
      <div class="tarjeta">
        <h3>Listado de Ponencias</h3>
        <?php foreach ($ponencias as $id => $p): ?>
          <div style="margin-bottom:12px; padding-bottom:10px; border-bottom:1px solid #e4e4e7;">
            <strong><?= h($p['titulo']) ?></strong><br>
            <span><?= h($p['ponente']) ?> - <?= h($p['horario']) ?></span><br>
            <a href="ponencias.php?id=<?= $id ?>" class="boton" style="margin-top:6px;">Ver detalle</a>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="tarjeta">
        <span class="etiqueta">Area: <?= h($actual['area']) ?></span>
        <h3><?= h($actual['titulo']) ?></h3>
        <p><strong>Ponente:</strong> <?= h($actual['ponente']) ?></p>
        <p><strong>Horario:</strong> <?= h($actual['horario']) ?></p>
        <p><strong>Resumen:</strong> <?= h($actual['resumen']) ?></p>
        <a href="registro.php" class="boton">Registrarme</a>
      </div>
    </section>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
