<?php
// Filtro de actividades en PHP usando $_GET para dia, tipo y cancha/sala
require_once __DIR__ . '/config/conexion.php';

$actividades = [
    ['dia' => 'Jueves', 'hora' => '09:00 - 11:00', 'actividad' => 'Recepcion y defensa baja', 'tipo' => 'Clinica', 'sala' => 'Cancha Central'],
    ['dia' => 'Jueves', 'hora' => '16:00 - 18:00', 'actividad' => 'Saque y transicion', 'tipo' => 'Entrenamiento', 'sala' => 'Cancha 2'],
    ['dia' => 'Viernes', 'hora' => '10:00 - 12:00', 'actividad' => 'Sistemas tacticos y bloqueo', 'tipo' => 'Clinica', 'sala' => 'Sala Tactica'],
    ['dia' => 'Sabado', 'hora' => '11:00 - 13:30', 'actividad' => 'Partido de fogueo Kittys', 'tipo' => 'Fogueo', 'sala' => 'Cancha Central']
];

$fDia = $_GET['dia'] ?? 'todos';
$fTipo = $_GET['tipo'] ?? 'todos';
$fSala = $_GET['sala'] ?? 'todos';

$filtradas = array_filter($actividades, function($act) use ($fDia, $fTipo, $fSala) {
    if ($fDia !== 'todos' && strtolower($act['dia']) !== strtolower($fDia)) return false;
    if ($fTipo !== 'todos' && strtolower($act['tipo']) !== strtolower($fTipo)) return false;
    if ($fSala !== 'todos' && strtolower($act['sala']) !== strtolower($fSala)) return false;
    return true;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Programa - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Programa de Actividades</h1>
      <p>Filtrado en servidor con PHP (<code>$_GET</code>).</p>
    </section>

    <form class="filtros" method="get" action="programa.php">
      <div class="campo">
        <label for="dia">Dia</label>
        <select id="dia" name="dia">
          <option value="todos" <?= $fDia === 'todos' ? 'selected' : '' ?>>Todos</option>
          <option value="Jueves" <?= $fDia === 'Jueves' ? 'selected' : '' ?>>Jueves</option>
          <option value="Viernes" <?= $fDia === 'Viernes' ? 'selected' : '' ?>>Viernes</option>
          <option value="Sabado" <?= $fDia === 'Sabado' ? 'selected' : '' ?>>Sabado</option>
        </select>
      </div>
      <div class="campo">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
          <option value="todos" <?= $fTipo === 'todos' ? 'selected' : '' ?>>Todos</option>
          <option value="Clinica" <?= $fTipo === 'Clinica' ? 'selected' : '' ?>>Clinica</option>
          <option value="Entrenamiento" <?= $fTipo === 'Entrenamiento' ? 'selected' : '' ?>>Entrenamiento</option>
          <option value="Fogueo" <?= $fTipo === 'Fogueo' ? 'selected' : '' ?>>Fogueo</option>
        </select>
      </div>
      <div class="campo">
        <label for="sala">Cancha / Sala</label>
        <select id="sala" name="sala">
          <option value="todos" <?= $fSala === 'todos' ? 'selected' : '' ?>>Todas</option>
          <option value="Cancha Central" <?= $fSala === 'Cancha Central' ? 'selected' : '' ?>>Cancha Central</option>
          <option value="Cancha 2" <?= $fSala === 'Cancha 2' ? 'selected' : '' ?>>Cancha 2</option>
          <option value="Sala Tactica" <?= $fSala === 'Sala Tactica' ? 'selected' : '' ?>>Sala Tactica</option>
        </select>
      </div>
      <button type="submit" class="boton">Filtrar</button>
    </form>

    <table class="tabla">
      <thead>
        <tr>
          <th>Dia</th>
          <th>Hora</th>
          <th>Actividad</th>
          <th>Tipo</th>
          <th>Cancha / Sala</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($filtradas)): ?>
          <tr><td colspan="5">No hay actividades con ese filtro.</td></tr>
        <?php else: ?>
          <?php foreach ($filtradas as $act): ?>
            <tr>
              <td><?= h($act['dia']) ?></td>
              <td><?= h($act['hora']) ?></td>
              <td><?= h($act['actividad']) ?></td>
              <td><?= h($act['tipo']) ?></td>
              <td><?= h($act['sala']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
