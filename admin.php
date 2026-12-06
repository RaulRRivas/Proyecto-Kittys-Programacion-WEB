<?php
require_once __DIR__ . '/config/conexion.php';

$avisoAdmin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion_admin'] ?? '') === 'agregar_producto') {
    $nombreP = trim($_POST['nombre_producto'] ?? '');
    $rolP = trim($_POST['tipo_perfil'] ?? 'producto');
    $precioP = (float)($_POST['precio_producto'] ?? 0);
    $cupoP = (int)($_POST['cupo_producto'] ?? 10);
    $descP = trim($_POST['desc_producto'] ?? 'Producto / cuota registrada por administrador.');

    if ($nombreP !== '' && $precioP > 0) {
        $nuevoId = empty($_SESSION['productos_cuotas']) ? 1 : (max(array_keys($_SESSION['productos_cuotas'])) + 1);
        $_SESSION['productos_cuotas'][$nuevoId] = [
            'id' => $nuevoId,
            'nombre' => $nombreP,
            'rol' => $rolP,
            'precio' => $precioP,
            'cupo' => max(0, $cupoP),
            'ventas' => 0,
            'descripcion' => $descP
        ];

        if ($dbConectada && $conn) {
            $sqlNew = "INSERT INTO dbo.productos_cuotas (nombre, tipo_perfil, precio, cupo_disponible, ventas_realizadas, descripcion) VALUES (?, ?, ?, ?, 0, ?)";
            @sqlsrv_query($conn, $sqlNew, [$nombreP, $rolP, $precioP, max(0, $cupoP), $descP]);
        }
        $avisoAdmin = "Producto / cuota agregado correctamente.";
    }
}

$totalRegistros = count($_SESSION['registros']);
$totalPagos = count($_SESSION['pagos']);
$totalVentasUnidades = 0;
$ingresosEstimados = 0.0;
foreach ($_SESSION['productos_cuotas'] as $p) {
    $totalVentasUnidades += (int)$p['ventas'];
    $ingresosEstimados += ((int)$p['ventas']) * ((float)$p['precio']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administrador - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Panel de Administrador</h1>
      <p>Consulta general y tabla de productos / cuotas con sus datos.</p>
    </section>

    <?php if ($avisoAdmin !== ''): ?>
      <div class="caja-aviso">
        <p><?= h($avisoAdmin) ?></p>
      </div>
    <?php endif; ?>

    <!-- Consulta general -->
    <section class="grid-3">
      <div class="tarjeta">
        <span class="etiqueta">Consulta General</span>
        <h3>Registros Capturados</h3>
        <p style="font-size:24px; font-weight:bold; color:#ff1e8a;"><?= (int)$totalRegistros ?></p>
        <p>Participantes y ponentes en sesion / BD.</p>
      </div>
      <div class="tarjeta">
        <span class="etiqueta">Consulta General</span>
        <h3>Unidades Vendidas</h3>
        <p style="font-size:24px; font-weight:bold; color:#ff1e8a;"><?= (int)$totalVentasUnidades ?></p>
        <p>Pagos realizados: <?= (int)$totalPagos ?></p>
      </div>
      <div class="tarjeta">
        <span class="etiqueta">Consulta General</span>
        <h3>Ingresos Acumulados</h3>
        <p style="font-size:24px; font-weight:bold; color:#111111;">$<?= number_format($ingresosEstimados, 2) ?> MXN</p>
        <p>Calculado segun ventas y cuotas.</p>
      </div>
    </section>

    <!-- Tabla de productos / cuotas con sus datos -->
    <section class="titulo-seccion">
      <h2>Tabla de Productos y Cuotas</h2>
      <p>Detalle de precios, cupo disponible y contador de ventas.</p>
    </section>

    <table class="tabla">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Tipo / Perfil</th>
          <th>Precio</th>
          <th>Cupo Disponible</th>
          <th>Ventas Realizadas</th>
          <th>Descripcion</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['productos_cuotas'] as $p): ?>
          <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><strong><?= h($p['nombre']) ?></strong></td>
            <td><?= h($p['rol']) ?></td>
            <td>$<?= number_format($p['precio'], 2) ?> MXN</td>
            <td><?= (int)$p['cupo'] ?></td>
            <td><?= (int)$p['ventas'] ?></td>
            <td><?= h($p['descripcion']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Alta rapida de producto / cuota -->
    <form class="tarjeta" method="post" action="admin.php" style="margin-bottom:24px;">
      <input type="hidden" name="accion_admin" value="agregar_producto">
      <h3>Agregar Producto o Cuota</h3>
      <div class="grid-2">
        <div class="campo">
          <label for="nombre_producto">Nombre</label>
          <input type="text" id="nombre_producto" name="nombre_producto" required placeholder="Ej. Pase Visitante">
        </div>
        <div class="campo">
          <label for="tipo_perfil">Tipo / Perfil</label>
          <select id="tipo_perfil" name="tipo_perfil">
            <option value="participante">participante</option>
            <option value="ponente">ponente</option>
            <option value="producto">producto</option>
          </select>
        </div>
        <div class="campo">
          <label for="precio_producto">Precio (MXN)</label>
          <input type="number" step="0.01" id="precio_producto" name="precio_producto" required placeholder="350.00">
        </div>
        <div class="campo">
          <label for="cupo_producto">Cupo inicial</label>
          <input type="number" id="cupo_producto" name="cupo_producto" value="20" min="0">
        </div>
      </div>
      <div class="campo">
        <label for="desc_producto">Descripcion</label>
        <input type="text" id="desc_producto" name="desc_producto" placeholder="Descripcion corta del producto o cuota">
      </div>
      <button type="submit" class="boton">Guardar en Tabla</button>
    </form>

    <!-- Consulta general de registros -->
    <section class="titulo-seccion">
      <h2>Consulta General de Registros</h2>
      <p>Listado de personas registradas en el sistema.</p>
    </section>

    <table class="tabla">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Rol</th>
          <th>Detalle</th>
          <th>Fecha</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['registros'] as $r): ?>
          <tr>
            <td><?= h($r['nombre']) ?></td>
            <td><?= h($r['correo']) ?></td>
            <td><?= h($r['rol']) ?></td>
            <td><?= h($r['detalle']) ?></td>
            <td><?= h($r['fecha']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
