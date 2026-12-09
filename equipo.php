<?php
// Seccion de Equipo Oficial en el servidor: cancha tipo VNL y tabla de jugadores
// La edicion de alineacion solo se permite con sesion de rol 'admin'
require_once __DIR__ . '/config/conexion.php';

$rolSesionActual = $_SESSION['usuario_actual']['rol_sesion'] ?? 'usuario';
$esAdminActual = function_exists('esAdmin') ? esAdmin() : ($rolSesionActual === 'admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion_equipo'] ?? '') === 'guardar_equipo') {
    // Bloquea modificaciones si el usuario actual no tiene rol 'admin'
    if (!$esAdminActual) {
        header("Location: equipo.php");
        exit;
    }

    $nombres = $_POST['eq_nombre'] ?? [];
    $dorsales = $_POST['eq_dorsal'] ?? [];
    $roles = $_POST['eq_rol'] ?? [];
    $fotos = $_POST['eq_foto'] ?? [];

    foreach ($_SESSION['equipo_vnl'] as $idx => &$jug) {
        if (!empty($nombres[$idx])) $jug['nombre'] = trim($nombres[$idx]);
        if (!empty($dorsales[$idx])) $jug['dorsal'] = trim($dorsales[$idx]);
        if (!empty($roles[$idx])) $jug['rol'] = trim($roles[$idx]);
        if (!empty($fotos[$idx])) $jug['foto'] = trim($fotos[$idx]);
    }
    unset($jug);
    header("Location: equipo.php");
    exit;
}

$delantera = array_filter($_SESSION['equipo_vnl'], fn($j) => ($j['zona'] ?? '') === 'delantera');
$zaguera = array_filter($_SESSION['equipo_vnl'], fn($j) => ($j['zona'] ?? '') !== 'delantera');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Equipo Oficial - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <div class="banner-equipo-mini">
      <div>
        <h2>Alineacion Oficial de Kittys</h2>
      </div>
      <!-- Boton de edicion visible unicamente para rol 'admin' -->
      <?php if ($esAdminActual): ?>
        <button type="button" id="btn-editar-equipo-srv" class="boton-secundario">Editar Integrantes</button>
      <?php endif; ?>
    </div>

    <section class="cancha-vnl-wrapper">
      <div class="cancha-vnl-borde">
        <div class="cancha-vnl-superficie">
          <div class="cancha-red-vnl">RED</div>

          <div class="fila-cancha-vnl">
            <?php foreach ($delantera as $jug): ?>
              <div class="jugador-cancha">
                <div class="jugador-foto-marco">
                  <img src="<?= h($jug['foto']) ?>" alt="<?= h($jug['nombre']) ?> - Dorsal <?= h($jug['dorsal']) ?>" onerror="this.onerror=null;this.src='img/kitty-guino.png';">
                </div>
                <div class="jugador-nombre"><?= h($jug['nombre']) ?></div>
                <span class="jugador-dorsal">#<?= h($jug['dorsal']) ?></span>
                <div class="jugador-rol"><?= h($jug['rol']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="linea-ataque-vnl"></div>

          <div class="fila-cancha-vnl">
            <?php foreach ($zaguera as $jug): ?>
              <div class="jugador-cancha">
                <div class="jugador-foto-marco">
                  <img src="<?= h($jug['foto']) ?>" alt="<?= h($jug['nombre']) ?> - Dorsal <?= h($jug['dorsal']) ?>" onerror="this.onerror=null;this.src='img/kitty-guino.png';">
                </div>
                <div class="jugador-nombre"><?= h($jug['nombre']) ?></div>
                <span class="jugador-dorsal">#<?= h($jug['dorsal']) ?></span>
                <div class="jugador-rol"><?= h($jug['rol']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Panel para editar integrantes disponible solo cuando la sesion es 'admin' -->
    <?php if ($esAdminActual): ?>
      <section id="panel-editor-equipo-srv" class="tarjeta oculto" style="margin-bottom:24px;">
        <h3>Personalizar Integrantes</h3>
        <form method="post" action="equipo.php">
          <input type="hidden" name="accion_equipo" value="guardar_equipo">
          <div class="grid-2">
            <?php foreach ($_SESSION['equipo_vnl'] as $idx => $jug): ?>
              <div class="tarjeta">
                <span class="etiqueta"><?= h($jug['slot']) ?></span>
                <div class="campo">
                  <label>Nombre</label>
                  <input type="text" name="eq_nombre[<?= $idx ?>]" value="<?= h($jug['nombre']) ?>">
                </div>
                <div class="grid-2" style="margin-bottom:0; gap:10px;">
                  <div class="campo" style="margin-bottom:0;">
                    <label>Dorsal</label>
                    <input type="text" name="eq_dorsal[<?= $idx ?>]" value="<?= h($jug['dorsal']) ?>">
                  </div>
                  <div class="campo" style="margin-bottom:0;">
                    <label>Posicion / Rol</label>
                    <input type="text" name="eq_rol[<?= $idx ?>]" value="<?= h($jug['rol']) ?>">
                  </div>
                </div>
                <div class="campo" style="margin-top:10px; margin-bottom:0;">
                  <label>Ruta local de foto</label>
                  <input type="text" name="eq_foto[<?= $idx ?>]" value="<?= h($jug['foto']) ?>">
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <button type="submit" class="boton">Guardar Alineacion</button>
        </form>
      </section>
    <?php endif; ?>

    <section class="titulo-seccion">
      <h2>Detalles de los Jugadores</h2>
    </section>

    <table class="tabla">
      <thead>
        <tr>
          <th>Zona</th>
          <th>Dorsal</th>
          <th>Nombre</th>
          <th>Posicion</th>
          <th>Ruta Imagen Local</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['equipo_vnl'] as $jug): ?>
          <tr>
            <td><strong><?= h($jug['slot']) ?></strong></td>
            <td>#<?= h($jug['dorsal']) ?></td>
            <td><?= h($jug['nombre']) ?></td>
            <td><?= h($jug['rol']) ?></td>
            <td><code><?= h($jug['foto']) ?></code></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
  <?php if ($esAdminActual): ?>
    <script>
      const btnEdSrv = document.getElementById("btn-editar-equipo-srv");
      const panEdSrv = document.getElementById("panel-editor-equipo-srv");
      if (btnEdSrv && panEdSrv) {
        btnEdSrv.addEventListener("click", () => panEdSrv.classList.toggle("oculto"));
      }
    </script>
  <?php endif; ?>
</body>
</html>