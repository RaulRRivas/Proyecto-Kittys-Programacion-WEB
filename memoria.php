<?php
// Repositorio de documentos PDF filtrable por ano y categoria en PHP
require_once __DIR__ . '/config/conexion.php';

$documentos = [
    ['nombre' => 'reglamento-kittys-2026.pdf', 'titulo' => 'Reglamento Oficial Kittys 2026', 'autor' => 'Comite Kittys', 'anio' => '2026', 'categoria' => 'Reglamento'],
    ['nombre' => 'manual-tecnico-voleibol-2025.pdf', 'titulo' => 'Manual Tecnico de Voleibol', 'autor' => 'Coach Laura Mendez', 'anio' => '2025', 'categoria' => 'Manual'],
    ['nombre' => 'memoria-copa-kittys-2024.pdf', 'titulo' => 'Memoria Copa Kittys 2024', 'autor' => 'Coordinacion Deportiva', 'anio' => '2024', 'categoria' => 'Memoria']
];

$fAnio = $_GET['anio'] ?? 'todos';
$fCat = $_GET['categoria'] ?? 'todos';

$docsFiltrados = array_filter($documentos, function($d) use ($fAnio, $fCat) {
    if ($fAnio !== 'todos' && $d['anio'] !== $fAnio) return false;
    if ($fCat !== 'todos' && strtolower($d['categoria']) !== strtolower($fCat)) return false;
    return true;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Memoria - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Memoria y Documentos PDF</h1>
      <p>Repositorio filtrado por edicion y categoria en PHP.</p>
    </section>

    <form class="filtros" method="get" action="memoria.php">
      <div class="campo">
        <label for="anio">Edicion / Ano</label>
        <select id="anio" name="anio">
          <option value="todos" <?= $fAnio === 'todos' ? 'selected' : '' ?>>Todos</option>
          <option value="2026" <?= $fAnio === '2026' ? 'selected' : '' ?>>2026</option>
          <option value="2025" <?= $fAnio === '2025' ? 'selected' : '' ?>>2025</option>
          <option value="2024" <?= $fAnio === '2024' ? 'selected' : '' ?>>2024</option>
        </select>
      </div>
      <div class="campo">
        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria">
          <option value="todos" <?= $fCat === 'todos' ? 'selected' : '' ?>>Todas</option>
          <option value="Reglamento" <?= $fCat === 'Reglamento' ? 'selected' : '' ?>>Reglamento</option>
          <option value="Manual" <?= $fCat === 'Manual' ? 'selected' : '' ?>>Manual</option>
          <option value="Memoria" <?= $fCat === 'Memoria' ? 'selected' : '' ?>>Memoria</option>
        </select>
      </div>
      <button type="submit" class="boton">Filtrar</button>
    </form>

    <section class="grid-3">
      <?php foreach ($docsFiltrados as $doc): ?>
        <article class="tarjeta">
          <span class="etiqueta">PDF - <?= h($doc['anio']) ?></span>
          <h3><?= h($doc['titulo']) ?></h3>
          <p><strong>Archivo:</strong> <?= h($doc['nombre']) ?></p>
          <p><strong>Autor:</strong> <?= h($doc['autor']) ?></p>
          <p><strong>Categoria:</strong> <?= h($doc['categoria']) ?></p>
          <a href="docs/<?= h($doc['nombre']) ?>" target="_blank" class="boton">Ver PDF</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
