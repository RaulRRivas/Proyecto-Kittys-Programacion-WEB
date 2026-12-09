<?php
// Panel de Administrador con CRUD completo (Crear, Editar, Eliminar) en $_SESSION y MySQL (proyecto_kittys_db)
require_once __DIR__ . '/config/conexion.php';

$avisoAdmin = '';
$errorAdmin = '';
$rolSesionActual = $_SESSION['usuario_actual']['rol_sesion'] ?? 'usuario';
$esAdminActual = esAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['accion_sesion'])) {
    if (!$esAdminActual) {
        $errorAdmin = 'Accion restringida: cambia a Sesion Admin en la barra superior para realizar operaciones CRUD.';
    } else {
    $accion = $_POST['accion_admin'] ?? '';

    // CREAR producto o cuota
    if ($accion === 'agregar_producto') {
        $nombreP = trim($_POST['nombre_producto'] ?? '');
        $rolP = trim($_POST['tipo_perfil'] ?? 'producto');
        $precioP = (float)($_POST['precio_producto'] ?? 0);
        $cupoP = max(0, (int)($_POST['cupo_producto'] ?? 20));
        $ventasP = max(0, (int)($_POST['ventas_producto'] ?? 0));
        $descP = trim($_POST['desc_producto'] ?? 'Producto / cuota registrada por administrador.');

        if ($nombreP !== '' && $precioP > 0) {
            $nuevoId = empty($_SESSION['productos_cuotas']) ? 1 : (max(array_keys($_SESSION['productos_cuotas'])) + 1);

            if ($dbConectada && $conn) {
                $stmt = @mysqli_prepare(
                    $conn,
                    "INSERT INTO productos_cuotas (nombre, tipo_perfil, precio, cupo_disponible, ventas_realizadas, descripcion) VALUES (?, ?, ?, ?, ?, ?)"
                );
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssdiis", $nombreP, $rolP, $precioP, $cupoP, $ventasP, $descP);
                    if (@mysqli_stmt_execute($stmt)) {
                        $insertId = (int)mysqli_insert_id($conn);
                        if ($insertId > 0) {
                            $nuevoId = $insertId;
                        }
                    }
                    mysqli_stmt_close($stmt);
                }
            }

            $_SESSION['productos_cuotas'][$nuevoId] = [
                'id' => $nuevoId,
                'nombre' => $nombreP,
                'rol' => $rolP,
                'precio' => $precioP,
                'cupo' => $cupoP,
                'ventas' => $ventasP,
                'descripcion' => $descP
            ];
            $avisoAdmin = "Producto / cuota agregado correctamente.";
        } else {
            $errorAdmin = "Completa nombre y precio mayor a 0.";
        }
    }

    // EDITAR / ACTUALIZAR producto o cuota (incluye ajuste de cupo/inventario y ventas)
    if ($accion === 'editar_producto') {
        $idEdit = (int)($_POST['id_producto'] ?? 0);
        $nombreP = trim($_POST['nombre_producto'] ?? '');
        $rolP = trim($_POST['tipo_perfil'] ?? 'producto');
        $precioP = (float)($_POST['precio_producto'] ?? 0);
        $cupoP = max(0, (int)($_POST['cupo_producto'] ?? 0));
        $ventasP = max(0, (int)($_POST['ventas_producto'] ?? 0));
        $descP = trim($_POST['desc_producto'] ?? '');

        if (isset($_SESSION['productos_cuotas'][$idEdit]) && $nombreP !== '' && $precioP > 0) {
            $_SESSION['productos_cuotas'][$idEdit] = [
                'id' => $idEdit,
                'nombre' => $nombreP,
                'rol' => $rolP,
                'precio' => $precioP,
                'cupo' => $cupoP,
                'ventas' => $ventasP,
                'descripcion' => $descP
            ];

            if ($dbConectada && $conn) {
                $stmt = @mysqli_prepare(
                    $conn,
                    "UPDATE productos_cuotas SET nombre = ?, tipo_perfil = ?, precio = ?, cupo_disponible = ?, ventas_realizadas = ?, descripcion = ? WHERE id_producto = ?"
                );
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssdiisi", $nombreP, $rolP, $precioP, $cupoP, $ventasP, $descP, $idEdit);
                    @mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
            $avisoAdmin = "Producto / cuota #{$idEdit} actualizado correctamente.";
        }
    }

    // ELIMINAR producto o cuota
    if ($accion === 'eliminar_producto') {
        $idDel = (int)($_POST['id_producto'] ?? 0);
        if (isset($_SESSION['productos_cuotas'][$idDel])) {
            unset($_SESSION['productos_cuotas'][$idDel]);
            if ($dbConectada && $conn) {
                $stmt = @mysqli_prepare($conn, "DELETE FROM productos_cuotas WHERE id_producto = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $idDel);
                    @mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
            $avisoAdmin = "Producto / cuota #{$idDel} eliminado.";
        }
    }

    // EDITAR registro de participante o coach
    if ($accion === 'editar_registro') {
        $idxReg = (int)($_POST['idx_registro'] ?? -1);
        $nomR = trim($_POST['nombre_reg'] ?? '');
        $corR = trim($_POST['correo_reg'] ?? '');
        $rolR = trim($_POST['rol_reg'] ?? 'participante');
        $detR = trim($_POST['detalle_reg'] ?? '');

        if (isset($_SESSION['registros'][$idxReg]) && $nomR !== '' && filter_var($corR, FILTER_VALIDATE_EMAIL)) {
            $correoAnterior = $_SESSION['registros'][$idxReg]['correo'] ?? '';
            $_SESSION['registros'][$idxReg]['nombre'] = $nomR;
            $_SESSION['registros'][$idxReg]['correo'] = $corR;
            $_SESSION['registros'][$idxReg]['rol'] = $rolR;
            $_SESSION['registros'][$idxReg]['detalle'] = $detR;

            if ($dbConectada && $conn && $correoAnterior !== '') {
                $stmt = @mysqli_prepare($conn, "UPDATE registros SET nombre = ?, correo = ?, rol = ? WHERE correo = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssss", $nomR, $corR, $rolR, $correoAnterior);
                    @mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
            $avisoAdmin = "Registro actualizado correctamente.";
        }
    }

    // ELIMINAR registro de participante o coach
    if ($accion === 'eliminar_registro') {
        $idxReg = (int)($_POST['idx_registro'] ?? -1);
        if (isset($_SESSION['registros'][$idxReg])) {
            $correoElim = $_SESSION['registros'][$idxReg]['correo'] ?? '';
            array_splice($_SESSION['registros'], $idxReg, 1);

            if ($dbConectada && $conn && $correoElim !== '') {
                $stmt = @mysqli_prepare($conn, "DELETE FROM registros WHERE correo = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "s", $correoElim);
                    @mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
            $avisoAdmin = "Registro eliminado.";
        }
        }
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
      <h1>Panel de Administrador (CRUD)</h1>
      <p>Consulta general, CRUD de productos/cuotas (cupo/ventas) y CRUD de registros en sesion / MySQL.</p>
    </section>

    <?php if ($avisoAdmin !== ''): ?>
      <div class="caja-aviso">
        <p><?= h($avisoAdmin) ?></p>
      </div>
    <?php endif; ?>

    <?php if (!$esAdminActual): ?>
      <div class="caja-aviso">
        <h3>Modo Consulta (Sesion Usuario)</h3>
        <p>Actualmente estas navegando como <strong>usuario</strong>. Puedes consultar las metricas y tablas, pero para crear, editar o eliminar registros debes cambiar a <strong>Sesion Admin</strong> en la barra superior.</p>
      </div>
    <?php endif; ?>

    <?php if ($errorAdmin !== ''): ?>
      <div class="caja-aviso">
        <p><?= h($errorAdmin) ?></p>
      </div>
    <?php endif; ?>

    <section class="grid-3">
      <div class="tarjeta">
        <span class="etiqueta">Consulta General</span>
        <h3>Registros Capturados</h3>
        <p style="font-size:24px; font-weight:bold; color:#ff1e8a;"><?= (int)$totalRegistros ?></p>
        <p>Participantes y coachs registrados.</p>
      </div>
      <div class="tarjeta">
        <span class="etiqueta">Consulta General</span>
        <h3>Unidades Vendidas</h3>
        <p style="font-size:24px; font-weight:bold; color:#ff1e8a;"><?= (int)$totalVentasUnidades ?></p>
        <p>Pagos registrados: <?= (int)$totalPagos ?></p>
      </div>
      <div class="tarjeta">
        <span class="etiqueta">Consulta General</span>
        <h3>Ingresos Acumulados</h3>
        <p style="font-size:24px; font-weight:bold; color:#111111;">$<?= number_format($ingresosEstimados, 2) ?> MXN</p>
        <p>Calculado segun ventas y cuotas.</p>
      </div>
    </section>

    <section class="titulo-seccion">
      <h2>Tabla de Productos y Cuotas (CRUD)</h2>
      <p>Edita precios, cupo disponible (inventario) o ventas, o elimina elementos.</p>
    </section>

    <table class="tabla">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Tipo / Perfil</th>
          <th>Precio</th>
          <th>Cupo</th>
          <th>Ventas</th>
          <th>Descripcion</th>
          <th>Acciones CRUD</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['productos_cuotas'] as $p): ?>
          <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><strong><?= h($p['nombre']) ?></strong></td>
            <td><?= h($p['rol']) ?></td>
            <td>$<?= number_format((float)$p['precio'], 2) ?> MXN</td>
            <td><?= (int)$p['cupo'] ?></td>
            <td><?= (int)$p['ventas'] ?></td>
            <td><?= h($p['descripcion']) ?></td>
            <td>
              <form method="post" action="admin.php" style="display:inline;">
                <input type="hidden" name="accion_admin" value="eliminar_producto">
                <input type="hidden" name="id_producto" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="boton-secundario" style="padding:4px 8px; font-size:12px;">Eliminar</button>
              </form>
            </td>
          </tr>
          <tr>
            <td colspan="8" style="background:#fafafa;">
              <form method="post" action="admin.php" style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                <input type="hidden" name="accion_admin" value="editar_producto">
                <input type="hidden" name="id_producto" value="<?= (int)$p['id'] ?>">
                <input type="text" name="nombre_producto" value="<?= h($p['nombre']) ?>" required style="padding:4px 7px; font-size:12px; width:190px;">
                <select name="tipo_perfil" style="padding:4px 7px; font-size:12px;">
                  <option value="participante" <?= $p['rol'] === 'participante' ? 'selected' : '' ?>>participante</option>
                  <option value="ponente" <?= $p['rol'] === 'ponente' ? 'selected' : '' ?>>ponente</option>
                  <option value="producto" <?= $p['rol'] === 'producto' ? 'selected' : '' ?>>producto</option>
                </select>
                <input type="number" step="0.01" name="precio_producto" value="<?= h($p['precio']) ?>" required style="padding:4px 7px; font-size:12px; width:95px;">
                <label style="font-size:12px;">Cupo:</label>
                <input type="number" name="cupo_producto" value="<?= (int)$p['cupo'] ?>" min="0" style="padding:4px 7px; font-size:12px; width:70px;">
                <label style="font-size:12px;">Ventas:</label>
                <input type="number" name="ventas_producto" value="<?= (int)$p['ventas'] ?>" min="0" style="padding:4px 7px; font-size:12px; width:70px;">
                <input type="text" name="desc_producto" value="<?= h($p['descripcion']) ?>" style="padding:4px 7px; font-size:12px; width:180px;">
                <button type="submit" class="boton" style="padding:4px 10px; font-size:12px;">Actualizar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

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

    <section class="titulo-seccion">
      <h2>Consulta General de Registros (CRUD)</h2>
      <p>Edita o elimina personas registradas en la sesion actual.</p>
    </section>

    <table class="tabla">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Rol</th>
          <th>Detalle</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['registros'] as $idx => $r): ?>
          <tr>
            <td><?= h($r['nombre']) ?></td>
            <td><?= h($r['correo']) ?></td>
            <td><?= h($r['rol']) ?></td>
            <td><?= h($r['detalle']) ?></td>
            <td><?= h($r['fecha']) ?></td>
            <td>
              <form method="post" action="admin.php" style="display:flex; gap:6px; flex-wrap:wrap;">
                <input type="hidden" name="accion_admin" value="editar_registro">
                <input type="hidden" name="idx_registro" value="<?= (int)$idx ?>">
                <input type="text" name="nombre_reg" value="<?= h($r['nombre']) ?>" style="padding:3px 6px; font-size:12px; width:115px;">
                <input type="email" name="correo_reg" value="<?= h($r['correo']) ?>" style="padding:3px 6px; font-size:12px; width:135px;">
                <input type="text" name="rol_reg" value="<?= h($r['rol']) ?>" style="padding:3px 6px; font-size:12px; width:85px;">
                <input type="text" name="detalle_reg" value="<?= h($r['detalle']) ?>" style="padding:3px 6px; font-size:12px; width:145px;">
                <button type="submit" class="boton" style="padding:3px 8px; font-size:12px;">Editar</button>
              </form>
              <form method="post" action="admin.php" style="display:inline; margin-top:4px;">
                <input type="hidden" name="accion_admin" value="eliminar_registro">
                <input type="hidden" name="idx_registro" value="<?= (int)$idx ?>">
                <button type="submit" class="boton-secundario" style="padding:3px 8px; font-size:12px;">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>