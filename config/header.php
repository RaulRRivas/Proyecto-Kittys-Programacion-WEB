<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<header class="encabezado">
  <a href="index.php" class="marca-kittys" title="Academia de Voleibol Kittys">
    <img src="img/kitty-guino.png" alt="Kitty con guino apoyada en Kittys" class="kitty-guino-img">
    <span class="marca-sub">ACADEMIA DE VOLEIBOL</span>
  </a>
  <ul class="menu">
    <li><a href="index.php" class="<?= $paginaActual === 'index.php' ? 'activo' : '' ?>">Home</a></li>
    <li><a href="programa.php" class="<?= $paginaActual === 'programa.php' ? 'activo' : '' ?>">Programa</a></li>
    <li><a href="ponencias.php" class="<?= $paginaActual === 'ponencias.php' ? 'activo' : '' ?>">Ponencias</a></li>
    <li><a href="memoria.php" class="<?= $paginaActual === 'memoria.php' ? 'activo' : '' ?>">Memoria</a></li>
    <li><a href="registro.php" class="<?= $paginaActual === 'registro.php' ? 'activo' : '' ?>">Registro</a></li>
    <li><a href="pagos.php" class="<?= $paginaActual === 'pagos.php' ? 'activo' : '' ?>">Pagos</a></li>
    <li><a href="admin.php" class="<?= $paginaActual === 'admin.php' ? 'activo' : '' ?>">Administrador</a></li>
  </ul>
</header>
<div class="barra-estado">
  <div>
    Sesion activa: <strong><?= h($_SESSION['usuario_actual']['nombre']) ?></strong>
    (Rol: <strong><?= h($_SESSION['usuario_actual']['rol']) ?></strong>)
  </div>
  <div>
    SQL Server 2022: <strong><?= $dbConectada ? 'Conectado (ProyectoKittysDB)' : 'Modo Sesion XAMPP (listo para SSMS)' ?></strong>
  </div>
</div>
