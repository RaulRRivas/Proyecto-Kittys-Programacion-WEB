<?php
// Encabezado compartido del lado del servidor: menu, sesion activa y cambio rapido de rol (usuario / admin)
$paginaActual = basename($_SERVER['PHP_SELF']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion_sesion'] ?? '') === 'cambiar_rol_sesion') {
    $nuevoRol = ($_POST['rol_sesion'] ?? 'usuario') === 'admin' ? 'admin' : 'usuario';
    $_SESSION['usuario_actual']['rol_sesion'] = $nuevoRol;
    if ($nuevoRol === 'admin' && $_SESSION['usuario_actual']['nombre'] === 'Invitado Kittys') {
        $_SESSION['usuario_actual']['nombre'] = 'Admin Kittys';
    } elseif ($nuevoRol === 'usuario' && $_SESSION['usuario_actual']['nombre'] === 'Admin Kittys') {
        $_SESSION['usuario_actual']['nombre'] = 'Invitado Kittys';
    }
    header("Location: " . $paginaActual);
    exit;
}

$rolSesionActual = $_SESSION['usuario_actual']['rol_sesion'] ?? 'usuario';
?>
<header class="encabezado">
  <a href="index.php" class="marca-kittys" title="Academia de Voleibol Kittys">
    <img src="img/kitty-guino.png" alt="Kitty con guino apoyada en Kittys" class="kitty-guino-img">
    <span class="marca-sub">ACADEMIA  KITTYS</span>
  </a>
  <ul class="menu">
    <li><a href="index.php" class="<?= $paginaActual === 'index.php' ? 'activo' : '' ?>">Menu Principal</a></li>
    <li><a href="programa.php" class="<?= $paginaActual === 'programa.php' ? 'activo' : '' ?>">Programa</a></li>
    <li><a href="ponencias.php" class="<?= $paginaActual === 'ponencias.php' ? 'activo' : '' ?>">Ponencias</a></li>
    <li><a href="memoria.php" class="<?= $paginaActual === 'memoria.php' ? 'activo' : '' ?>">Memoria</a></li>
    <li><a href="registro.php" class="<?= $paginaActual === 'registro.php' ? 'activo' : '' ?>">Registro</a></li>
    <li><a href="equipo.php" class="<?= $paginaActual === 'equipo.php' ? 'activo' : '' ?>">Equipo Oficial</a></li>
    <li><a href="pagos.php" class="<?= $paginaActual === 'pagos.php' ? 'activo' : '' ?>">Pagos</a></li>
    <li><a href="admin.php" class="<?= $paginaActual === 'admin.php' ? 'activo' : '' ?>">Administrador</a></li>
  </ul>
</header>
<div class="barra-estado">
  <div>
    Sesion activa: <strong><?= h($_SESSION['usuario_actual']['nombre']) ?></strong>
    (Tipo sesion: <strong><?= h($rolSesionActual) ?></strong>)
  </div>
  <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
    <span>Base de datos MySQL: <strong><?= $dbConectada ? 'Conectado (proyecto_kittys_db)' : 'Modo Sesion PHP (Respaldo)' ?></strong></span>
    <form method="post" action="<?= h($paginaActual) ?>" style="display:inline-flex; gap:6px; align-items:center;">
      <input type="hidden" name="accion_sesion" value="cambiar_rol_sesion">
      <select name="rol_sesion" aria-label="Cambiar tipo de sesion" style="padding:3px 6px; font-size:12px;">
        <option value="usuario" <?= $rolSesionActual === 'usuario' ? 'selected' : '' ?>>Sesion Usuario</option>
        <option value="admin" <?= $rolSesionActual === 'admin' ? 'selected' : '' ?>>Sesion Admin</option>
      </select>
      <button type="submit" class="boton-secundario" style="padding:3px 8px; font-size:12px;">Cambiar</button>
    </form>
  </div>
</div>
