<?php
// Pagos con Carrito de Compras multi-producto y multi-unidad + PayPal (Sandbox / Login)
// Actualiza cupo y ventas de cada articulo en $_SESSION y MySQL (proyecto_kittys_db) y registra pagos y detalle_pagos
require_once __DIR__ . '/config/conexion.php';

if (!isset($_SESSION['carrito_pagos']) || !is_array($_SESSION['carrito_pagos'])) {
    $_SESSION['carrito_pagos'] = [];
}

$ultimoRecibo = null;
$errorPago = '';
$avisoCarrito = '';

foreach ($_SESSION['carrito_pagos'] as $idProdCar => $cantCar) {
    if (!isset($_SESSION['productos_cuotas'][$idProdCar])) {
        unset($_SESSION['carrito_pagos'][$idProdCar]);
        continue;
    }
    $cupoDisp = (int)$_SESSION['productos_cuotas'][$idProdCar]['cupo'];
    if ($cupoDisp <= 0) {
        unset($_SESSION['carrito_pagos'][$idProdCar]);
    } elseif ((int)$cantCar > $cupoDisp) {
        $_SESSION['carrito_pagos'][$idProdCar] = $cupoDisp;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['accion_sesion'])) {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar_carrito') {
        $idProd = (int)($_POST['id_producto'] ?? 0);
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

        if (!isset($_SESSION['productos_cuotas'][$idProd])) {
            $errorPago = "El concepto seleccionado no existe.";
        } else {
            $cupoDisp = (int)$_SESSION['productos_cuotas'][$idProd]['cupo'];
            $enCarrito = (int)($_SESSION['carrito_pagos'][$idProd] ?? 0);
            $nuevaCant = $enCarrito + $cantidad;

            if ($cupoDisp <= 0) {
                $errorPago = "No hay cupo/stock disponible para este concepto.";
            } elseif ($nuevaCant > $cupoDisp) {
                $_SESSION['carrito_pagos'][$idProd] = $cupoDisp;
                $errorPago = "Solo hay {$cupoDisp} disponibles de '{$_SESSION['productos_cuotas'][$idProd]['nombre']}'. Se ajusto el carrito al maximo disponible.";
            } else {
                $_SESSION['carrito_pagos'][$idProd] = $nuevaCant;
                $avisoCarrito = "Se agregaron {$cantidad} unidad(es) de '{$_SESSION['productos_cuotas'][$idProd]['nombre']}' al carrito.";
            }
        }
    }

    if ($accion === 'actualizar_carrito') {
        $idProd = (int)($_POST['id_producto'] ?? 0);
        $nuevaCant = (int)($_POST['cantidad'] ?? 0);

        if (isset($_SESSION['productos_cuotas'][$idProd])) {
            $cupoDisp = (int)$_SESSION['productos_cuotas'][$idProd]['cupo'];
            if ($nuevaCant <= 0) {
                unset($_SESSION['carrito_pagos'][$idProd]);
                $avisoCarrito = "Articulo eliminado del carrito.";
            } else {
                $_SESSION['carrito_pagos'][$idProd] = min($nuevaCant, max(1, $cupoDisp));
                $avisoCarrito = "Cantidad actualizada en el carrito.";
            }
        }
    }

    if ($accion === 'quitar_carrito') {
        $idProd = (int)($_POST['id_producto'] ?? 0);
        if (isset($_SESSION['carrito_pagos'][$idProd])) {
            unset($_SESSION['carrito_pagos'][$idProd]);
            $avisoCarrito = "Articulo quitado del carrito.";
        }
    }

    if ($accion === 'vaciar_carrito') {
        $_SESSION['carrito_pagos'] = [];
        $avisoCarrito = "Carrito vaciado.";
    }

    if ($accion === 'pagar_carrito_paypal') {
        $nombreCliente = trim($_POST['nombre_cliente'] ?? ($_SESSION['usuario_actual']['nombre'] ?? 'Cliente Kittys'));
        $correoPaypal = trim($_POST['correo_paypal'] ?? '');
        $orderIdSdk = trim($_POST['paypal_order_id'] ?? '');
        $metodoOrigen = trim($_POST['metodo_origen'] ?? 'PayPal Sandbox Checkout');

        if (empty($_SESSION['carrito_pagos'])) {
            $errorPago = "Tu carrito esta vacio. Agrega al menos un producto o cuota antes de pagar.";
        } elseif ($correoPaypal === '' || !filter_var($correoPaypal, FILTER_VALIDATE_EMAIL)) {
            $errorPago = "Ingresa un correo valido de cuenta PayPal para autorizar el pago.";
        } else {
            $itemsCompra = [];
            $totalGeneral = 0.0;
            $totalUnidadesOrden = 0;
            $sinStock = false;

            foreach ($_SESSION['carrito_pagos'] as $idProd => $cant) {
                $cant = (int)$cant;
                if ($cant <= 0 || !isset($_SESSION['productos_cuotas'][$idProd])) {
                    continue;
                }
                $prod = $_SESSION['productos_cuotas'][$idProd];
                $cupoDisp = (int)$prod['cupo'];
                if ($cant > $cupoDisp) {
                    $errorPago = "Cupo insuficiente para '{$prod['nombre']}' (solicitado: {$cant}, disponible: {$cupoDisp}).";
                    $sinStock = true;
                    break;
                }
                $subtotal = (float)$prod['precio'] * $cant;
                $totalGeneral += $subtotal;
                $totalUnidadesOrden += $cant;

                $itemsCompra[] = [
                    'id_producto' => (int)$idProd,
                    'nombre' => $prod['nombre'],
                    'rol' => $prod['rol'],
                    'cantidad' => $cant,
                    'precio_unitario' => number_format((float)$prod['precio'], 2, '.', ''),
                    'subtotal' => number_format($subtotal, 2, '.', '')
                ];
            }

            if (!$sinStock && !empty($itemsCompra)) {
                $fechaTag = date('Ymd');
                $randCode = rand(1000, 9999);
                $folio = 'KTS-' . $fechaTag . '-' . $randCode;
                $orderId = ($orderIdSdk !== '') ? $orderIdSdk : ('PP-' . $fechaTag . '-' . $randCode);

                foreach ($itemsCompra as &$ic) {
                    $idP = $ic['id_producto'];
                    $cantP = $ic['cantidad'];
                    $_SESSION['productos_cuotas'][$idP]['cupo'] = (int)$_SESSION['productos_cuotas'][$idP]['cupo'] - $cantP;
                    $_SESSION['productos_cuotas'][$idP]['ventas'] = (int)$_SESSION['productos_cuotas'][$idP]['ventas'] + $cantP;
                    $ic['cupo_restante'] = $_SESSION['productos_cuotas'][$idP]['cupo'];
                    $ic['ventas_totales'] = $_SESSION['productos_cuotas'][$idP]['ventas'];

                    if ($dbConectada && $conn) {
                        $stmtUpd = @mysqli_prepare(
                            $conn,
                            "UPDATE productos_cuotas SET cupo_disponible = GREATEST(0, cupo_disponible - ?), ventas_realizadas = ventas_realizadas + ? WHERE id_producto = ?"
                        );
                        if ($stmtUpd) {
                            mysqli_stmt_bind_param($stmtUpd, "iii", $cantP, $cantP, $idP);
                            @mysqli_stmt_execute($stmtUpd);
                            mysqli_stmt_close($stmtUpd);
                        }
                    }
                }
                unset($ic);

                $resumenConceptos = implode(' | ', array_map(function($x) {
                    return $x['nombre'] . ' (x' . $x['cantidad'] . ')';
                }, $itemsCompra));

                $primerItem = $itemsCompra[0];
                $clienteFinal = $nombreCliente !== '' ? $nombreCliente : 'Cliente Kittys';
                $metodoFinal = $metodoOrigen . ' (' . $correoPaypal . ')';

                $recibo = [
                    'folio' => $folio,
                    'order_id' => $orderId,
                    'id_producto' => $primerItem['id_producto'],
                    'concepto' => $resumenConceptos,
                    'items' => $itemsCompra,
                    'cantidad' => $totalUnidadesOrden,
                    'precio_unitario' => $primerItem['precio_unitario'],
                    'monto' => number_format($totalGeneral, 2, '.', ''),
                    'moneda' => 'MXN',
                    'cliente' => $clienteFinal,
                    'correo_paypal' => $correoPaypal,
                    'rol' => $primerItem['rol'],
                    'metodo' => $metodoOrigen,
                    'fecha' => date('Y-m-d H:i'),
                    'cupo_restante' => (int)$primerItem['cupo_restante'],
                    'ventas_totales' => (int)$primerItem['ventas_totales']
                ];

                $_SESSION['pagos'][] = $recibo;
                $_SESSION['ultimo_recibo'] = $recibo;
                $_SESSION['carrito_pagos'] = [];
                $ultimoRecibo = $recibo;

                if ($dbConectada && $conn) {
                    $idProdCab = (int)$primerItem['id_producto'];
                    $stmtPago = @mysqli_prepare(
                        $conn,
                        "INSERT INTO pagos (folio, order_id, id_producto, nombre_cliente, correo_paypal, rol_cliente, cantidad_unidades, monto, metodo_pago) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    if ($stmtPago) {
                        mysqli_stmt_bind_param(
                            $stmtPago,
                            "ssisssids",
                            $folio,
                            $orderId,
                            $idProdCab,
                            $clienteFinal,
                            $correoPaypal,
                            $primerItem['rol'],
                            $totalUnidadesOrden,
                            $totalGeneral,
                            $metodoFinal
                        );
                        if (@mysqli_stmt_execute($stmtPago)) {
                            $idPagoInsertado = (int)mysqli_insert_id($conn);
                            if ($idPagoInsertado > 0) {
                                $stmtDet = @mysqli_prepare(
                                    $conn,
                                    "INSERT INTO detalle_pagos (id_pago, id_producto, nombre_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?, ?)"
                                );
                                if ($stmtDet) {
                                    foreach ($itemsCompra as $ic) {
                                        $idpD = (int)$ic['id_producto'];
                                        $nomD = $ic['nombre'];
                                        $canD = (int)$ic['cantidad'];
                                        $preD = (float)$ic['precio_unitario'];
                                        $subD = (float)$ic['subtotal'];
                                        mysqli_stmt_bind_param($stmtDet, "iisidd", $idPagoInsertado, $idpD, $nomD, $canD, $preD, $subD);
                                        @mysqli_stmt_execute($stmtDet);
                                    }
                                    mysqli_stmt_close($stmtDet);
                                }
                            }
                        }
                        mysqli_stmt_close($stmtPago);
                    }
                }
            }
        }
    }
} elseif (isset($_SESSION['ultimo_recibo'])) {
    $ultimoRecibo = $_SESSION['ultimo_recibo'];
}

$preseleccion = isset($_GET['producto']) ? (int)$_GET['producto'] : 0;

$detalleCarrito = [];
$subtotalCarrito = 0.0;
$totalArticulosCarrito = 0;

foreach ($_SESSION['carrito_pagos'] as $idProd => $cant) {
    if (!isset($_SESSION['productos_cuotas'][$idProd])) {
        continue;
    }
    $prod = $_SESSION['productos_cuotas'][$idProd];
    $cant = (int)$cant;
    $sub = (float)$prod['precio'] * $cant;
    $subtotalCarrito += $sub;
    $totalArticulosCarrito += $cant;

    $detalleCarrito[] = [
        'id' => (int)$idProd,
        'nombre' => $prod['nombre'],
        'precio' => (float)$prod['precio'],
        'cupo' => (int)$prod['cupo'],
        'cantidad' => $cant,
        'subtotal' => $sub
    ];
}

$totalOperacionesCuenta = count($_SESSION['pagos']);
$totalUnidadesCuenta = 0;
$totalGastadoCuenta = 0.0;
foreach ($_SESSION['pagos'] as $pg) {
    $totalUnidadesCuenta += (int)($pg['cantidad'] ?? 1);
    $totalGastadoCuenta += (float)($pg['monto'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagos y Carrito PayPal - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
  <script src="https://www.paypal.com/sdk/js?client-id=sb&currency=MXN&intent=capture"></script>
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Pagos y Carrito con PayPal</h1>
      <p>Agrega varias unidades de distintos productos o cuotas al carrito y paga todo en un solo movimiento.</p>
    </section>

    <?php if ($avisoCarrito !== ''): ?>
      <div class="caja-aviso">
        <p><?= h($avisoCarrito) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($errorPago !== ''): ?>
      <div class="caja-aviso">
        <h3>Aviso</h3>
        <p><?= h($errorPago) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($ultimoRecibo !== null): ?>
      <div class="caja-aviso">
        <h3>Pago de Carrito Aprobado - Folio: <?= h($ultimoRecibo['folio']) ?></h3>
        <p><strong>ID Transaccion:</strong> <code><?= h($ultimoRecibo['order_id'] ?? 'N/A') ?></code> &nbsp;|&nbsp; <strong>Cuenta PayPal:</strong> <?= h($ultimoRecibo['correo_paypal'] ?? 'sandbox@paypal.com') ?></p>
        <p><strong>Cliente:</strong> <?= h($ultimoRecibo['cliente']) ?> &nbsp;|&nbsp; <strong>Unidades totales:</strong> <?= (int)($ultimoRecibo['cantidad'] ?? 1) ?> &nbsp;|&nbsp; <strong>Total pagado:</strong> $<?= h($ultimoRecibo['monto']) ?> MXN</p>
        <?php if (!empty($ultimoRecibo['items']) && is_array($ultimoRecibo['items'])): ?>
          <ul style="margin:8px 0 10px 18px; font-size:13px;">
            <?php foreach ($ultimoRecibo['items'] as $it): ?>
              <li>
                <strong><?= h($it['nombre']) ?></strong> — <?= (int)$it['cantidad'] ?> x $<?= h($it['precio_unitario']) ?> = <strong>$<?= h($it['subtotal']) ?> MXN</strong>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p><strong>Concepto:</strong> <?= h($ultimoRecibo['concepto']) ?></p>
        <?php endif; ?>
        <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
          <a href="recibo_pdf.php?folio=<?= urlencode($ultimoRecibo['folio']) ?>" target="_blank" class="boton">Descargar Recibo en PDF</a>
          <a href="admin.php" class="boton-secundario">Ver Inventario / Ventas</a>
        </div>
      </div>
    <?php endif; ?>

    <section class="tarjeta" style="margin-bottom:24px; border-left:5px solid #ff1e8a;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
        <div>
          <span class="etiqueta">Carrito Activo</span>
          <h2 style="margin-top:4px;">Tu Carrito de Pagos (<?= (int)$totalArticulosCarrito ?> unidad<?= $totalArticulosCarrito === 1 ? '' : 'es' ?>)</h2>
        </div>
        <?php if (!empty($detalleCarrito)): ?>
          <form method="post" action="pagos.php" style="display:inline;">
            <input type="hidden" name="accion" value="vaciar_carrito">
            <button type="submit" class="boton-secundario" style="padding:6px 12px; font-size:12px;">Vaciar Carrito</button>
          </form>
        <?php endif; ?>
      </div>

      <?php if (empty($detalleCarrito)): ?>
        <p>Tu carrito esta vacio. Elige la cantidad en cualquiera de las tarjetas de abajo y haz clic en <strong>Agregar al Carrito</strong>.</p>
      <?php else: ?>
        <table class="tabla" style="margin-bottom:14px;">
          <thead>
            <tr>
              <th>Concepto</th>
              <th>Precio Unit.</th>
              <th>Cantidad</th>
              <th>Subtotal</th>
              <th>Accion</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($detalleCarrito as $dc): ?>
              <tr>
                <td><strong><?= h($dc['nombre']) ?></strong></td>
                <td>$<?= number_format($dc['precio'], 2) ?> MXN</td>
                <td>
                  <form method="post" action="pagos.php" style="display:flex; gap:6px; align-items:center;">
                    <input type="hidden" name="accion" value="actualizar_carrito">
                    <input type="hidden" name="id_producto" value="<?= (int)$dc['id'] ?>">
                    <input type="number" name="cantidad" value="<?= (int)$dc['cantidad'] ?>" min="1" max="<?= max(1, (int)$dc['cupo']) ?>" style="width:65px; padding:4px 6px; font-size:12px;">
                    <button type="submit" class="boton-secundario" style="padding:4px 8px; font-size:12px;">Actualizar</button>
                  </form>
                </td>
                <td><strong>$<?= number_format($dc['subtotal'], 2) ?> MXN</strong></td>
                <td>
                  <form method="post" action="pagos.php" style="display:inline;">
                    <input type="hidden" name="accion" value="quitar_carrito">
                    <input type="hidden" name="id_producto" value="<?= (int)$dc['id'] ?>">
                    <button type="submit" class="boton-secundario" style="padding:4px 8px; font-size:12px;">Quitar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
          <div style="font-size:16px;">
            <strong>Total del Carrito:</strong>
            <span style="color:#ff1e8a; font-weight:bold; font-size:20px;">$<?= number_format($subtotalCarrito, 2) ?> MXN</span>
          </div>
          <button type="button" id="btn-pagar-carrito-pp" class="boton">
            Pagar Carrito con PayPal ($<?= number_format($subtotalCarrito, 2) ?>)
          </button>
        </div>
      <?php endif; ?>
    </section>

    <section class="titulo-seccion">
      <h2>Cuotas y Productos Disponibles</h2>
      <p>Selecciona cuantas unidades quieres de cada elemento y sumalas al carrito.</p>
    </section>

    <section class="grid-2">
      <?php foreach ($_SESSION['productos_cuotas'] as $id => $item): ?>
        <?php
        $cupoItem = (int)$item['cupo'];
        $cantActualCar = (int)($_SESSION['carrito_pagos'][$id] ?? 0);
        $restanteParaCarrito = max(0, $cupoItem - $cantActualCar);
        ?>
        <article class="tarjeta" style="<?= $preseleccion === (int)$id ? 'border-color:#ff1e8a; border-width:2px;' : '' ?>">
          <span class="etiqueta">Perfil: <?= h($item['rol']) ?></span>
          <h3><?= h($item['nombre']) ?></h3>
          <p><?= h($item['descripcion']) ?></p>
          <p><strong>Precio unitario:</strong> $<?= number_format((float)$item['precio'], 2) ?> MXN</p>
          <p>
            <strong>Cupo / Stock disponible:</strong> <?= $cupoItem ?>
            &nbsp;|&nbsp; <strong>Ventas:</strong> <?= (int)$item['ventas'] ?>
            <?php if ($cantActualCar > 0): ?>
              &nbsp;|&nbsp; <strong style="color:#ff1e8a;">En carrito: <?= $cantActualCar ?></strong>
            <?php endif; ?>
          </p>

          <form method="post" action="pagos.php" style="margin-top:10px; display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
            <input type="hidden" name="accion" value="agregar_carrito">
            <input type="hidden" name="id_producto" value="<?= (int)$id ?>">
            <div class="campo" style="margin-bottom:0; width:120px;">
              <label for="cant-agregar-<?= (int)$id ?>">Unidades</label>
              <input
                type="number"
                id="cant-agregar-<?= (int)$id ?>"
                name="cantidad"
                value="1"
                min="1"
                max="<?= max(1, $restanteParaCarrito) ?>"
                <?= $restanteParaCarrito <= 0 ? 'disabled' : '' ?>
              >
            </div>
            <button type="submit" class="boton" <?= $restanteParaCarrito <= 0 ? 'disabled' : '' ?>>
              <?= $restanteParaCarrito > 0 ? 'Agregar al Carrito' : 'Maximo en Carrito / Sin Cupo' ?>
            </button>
          </form>
        </article>
      <?php endforeach; ?>
    </section>

    <section class="titulo-seccion" style="margin-top:28px;">
      <h2>Mi Cuenta de Pagos (Historial de Compras)</h2>
      <p>
        Pedidos realizados: <strong><?= (int)$totalOperacionesCuenta ?></strong> &nbsp;|&nbsp;
        Unidades adquiridas: <strong><?= (int)$totalUnidadesCuenta ?></strong> &nbsp;|&nbsp;
        Total acumulado: <strong>$<?= number_format($totalGastadoCuenta, 2) ?> MXN</strong>
      </p>
    </section>

    <?php if (empty($_SESSION['pagos'])): ?>
      <div class="tarjeta">
        <p>Aun no has realizado pagos en esta sesion.</p>
      </div>
    <?php else: ?>
      <table class="tabla">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Fecha</th>
            <th>Concepto(s)</th>
            <th>Unidades</th>
            <th>Total</th>
            <th>Cuenta PayPal</th>
            <th>Recibo</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_reverse($_SESSION['pagos']) as $pg): ?>
            <tr>
              <td><strong><?= h($pg['folio']) ?></strong></td>
              <td><?= h($pg['fecha']) ?></td>
              <td><?= h($pg['concepto']) ?></td>
              <td><?= (int)($pg['cantidad'] ?? 1) ?></td>
              <td>$<?= h($pg['monto']) ?> MXN</td>
              <td><?= h($pg['correo_paypal'] ?? 'PayPal Sandbox') ?></td>
              <td>
                <a href="recibo_pdf.php?folio=<?= urlencode($pg['folio']) ?>" target="_blank" class="boton-secundario" style="padding:4px 8px; font-size:12px;">PDF</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>

  <div id="modal-paypal-kittys" class="oculto" style="position:fixed; inset:0; background:rgba(0,0,0,0.68); display:none; align-items:center; justify-content:center; padding:16px; z-index:999;">
    <div class="tarjeta" style="max-width:480px; width:100%; border-top:6px solid #003087; position:relative;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <strong style="font-size:20px; color:#003087;">Pay<span style="color:#0079C1;">Pal</span> <span style="font-size:12px; color:#555;">Checkout Carrito</span></strong>
        <button type="button" id="btn-cerrar-modal-pp" class="boton-secundario" style="padding:3px 9px; font-size:12px;">Cerrar</button>
      </div>

      <div style="background:#f4f6f9; border:1px solid #d9e1ec; border-radius:4px; padding:10px 12px; margin-bottom:14px; font-size:13px;">
        <div><strong>Comercio:</strong> Academia de Voleibol Kittys</div>
        <div id="pp-lista-carrito" style="margin:6px 0;"></div>
        <div><strong>Unidades totales:</strong> <span id="pp-resumen-cantidad"><?= (int)$totalArticulosCarrito ?></span> &nbsp;|&nbsp; <strong>Total:</strong> <span id="pp-resumen-total" style="color:#003087; font-weight:bold;">$<?= number_format($subtotalCarrito, 2) ?> MXN</span></div>
      </div>

      <form id="form-confirmar-paypal" method="post" action="pagos.php">
        <input type="hidden" name="accion" value="pagar_carrito_paypal">
        <input type="hidden" name="paypal_order_id" id="pp-input-order-id" value="">
        <input type="hidden" name="metodo_origen" id="pp-input-metodo" value="PayPal Sandbox Login">

        <div class="campo">
          <label for="pp-nombre-cliente">Nombre del titular</label>
          <input type="text" id="pp-nombre-cliente" name="nombre_cliente" value="<?= h($_SESSION['usuario_actual']['nombre']) ?>" required>
        </div>

        <div class="campo">
          <label for="pp-correo-login">Correo de tu cuenta PayPal</label>
          <input type="email" id="pp-correo-login" name="correo_paypal" value="comprador-kittys@sandbox.paypal.com" required placeholder="tu-correo@paypal.com">
        </div>

        <div class="campo">
          <label for="pp-pass-login">Contrasena PayPal (prueba)</label>
          <input type="password" id="pp-pass-login" value="kittys2027" required placeholder="********">
        </div>

        <button type="submit" class="boton" style="width:100%; background-color:#0070ba; margin-bottom:10px;">
          Iniciar Sesion y Pagar Carrito en PayPal
        </button>
      </form>

      <div id="paypal-sdk-container" style="margin-top:6px;"></div>
    </div>
  </div>

  <?php require_once __DIR__ . '/config/footer.php'; ?>

  <script>
    (function() {
      const itemsCarrito = <?= json_encode($detalleCarrito, JSON_UNESCAPED_UNICODE) ?>;
      const totalCarrito = <?= json_encode(round($subtotalCarrito, 2)) ?>;

      const modal = document.getElementById("modal-paypal-kittys");
      const btnAbrir = document.getElementById("btn-pagar-carrito-pp");
      const btnCerrar = document.getElementById("btn-cerrar-modal-pp");
      const formConfirmar = document.getElementById("form-confirmar-paypal");
      const listaCarritoEl = document.getElementById("pp-lista-carrito");
      const inputOrderId = document.getElementById("pp-input-order-id");
      const inputMetodo = document.getElementById("pp-input-metodo");

      if (listaCarritoEl && Array.isArray(itemsCarrito)) {
        listaCarritoEl.innerHTML = itemsCarrito.map(function(it) {
          return "<div>• " + it.nombre + " (x" + it.cantidad + ") — $" + Number(it.subtotal).toFixed(2) + " MXN</div>";
        }).join("");
      }

      if (btnAbrir && modal) {
        btnAbrir.addEventListener("click", function() {
          inputOrderId.value = "";
          inputMetodo.value = "PayPal Sandbox Login";
          modal.classList.remove("oculto");
          modal.style.display = "flex";
        });
      }

      if (btnCerrar && modal) {
        btnCerrar.addEventListener("click", function() {
          modal.style.display = "none";
          modal.classList.add("oculto");
        });
      }

      if (window.paypal && document.getElementById("paypal-sdk-container") && totalCarrito > 0) {
        const descPedido = itemsCarrito.map(function(it) {
          return it.nombre + " x" + it.cantidad;
        }).join(", ").slice(0, 120);

        window.paypal.Buttons({
          style: { layout: "horizontal", color: "gold", shape: "rect", label: "paypal", tagline: false },
          createOrder: function(data, actions) {
            return actions.order.create({
              purchase_units: [{
                description: descPedido || "Pedido Academia Kittys",
                amount: { currency_code: "MXN", value: Number(totalCarrito).toFixed(2) }
              }]
            });
          },
          onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
              inputOrderId.value = details.id || data.orderID || "";
              inputMetodo.value = "PayPal JS SDK (Sandbox)";
              if (details && details.payer && details.payer.email_address) {
                document.getElementById("pp-correo-login").value = details.payer.email_address;
              }
              formConfirmar.submit();
            });
          }
        }).render("#paypal-sdk-container");
      }
    })();
  </script>
</body>
</html>