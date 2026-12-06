<?php
require_once __DIR__ . '/config/conexion.php';

$ultimoRecibo = null;
$errorPago = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'pagar_paypal') {
    $idProd = (int)($_POST['id_producto'] ?? 1);
    $nombreCliente = trim($_POST['nombre_cliente'] ?? $_SESSION['usuario_actual']['nombre']);
    $rolCliente = trim($_POST['rol_cliente'] ?? $_SESSION['usuario_actual']['rol']);

    if (!isset($_SESSION['productos_cuotas'][$idProd])) {
        $idProd = 1;
    }

    $item = $_SESSION['productos_cuotas'][$idProd];
    if ($item['cupo'] > 0) {
        $_SESSION['productos_cuotas'][$idProd]['cupo'] = $item['cupo'] - 1;
        $_SESSION['productos_cuotas'][$idProd]['ventas'] = $item['ventas'] + 1;

        $folio = 'KTS-' . date('Ymd') . '-' . rand(1000, 9999);
        $recibo = [
            'folio' => $folio,
            'id_producto' => $idProd,
            'concepto' => $item['nombre'],
            'cliente' => $nombreCliente !== '' ? $nombreCliente : 'Cliente Kittys',
            'rol' => $rolCliente,
            'monto' => number_format($item['precio'], 2),
            'metodo' => 'PayPal',
            'fecha' => date('Y-m-d H:i:s'),
            'cupo_restante' => $_SESSION['productos_cuotas'][$idProd]['cupo'],
            'ventas_totales' => $_SESSION['productos_cuotas'][$idProd]['ventas']
        ];

        $_SESSION['pagos'][] = $recibo;
        $_SESSION['ultimo_recibo'] = $recibo;
        $ultimoRecibo = $recibo;

        if ($dbConectada && $conn) {
            $sqlUpd = "UPDATE dbo.productos_cuotas SET cupo_disponible = cupo_disponible - 1, ventas_realizadas = ventas_realizadas + 1 WHERE id_producto = ? AND cupo_disponible > 0";
            @sqlsrv_query($conn, $sqlUpd, [$idProd]);

            $sqlPago = "INSERT INTO dbo.pagos (folio, id_producto, nombre_cliente, rol_cliente, monto, metodo_pago) VALUES (?, ?, ?, ?, ?, 'PayPal')";
            @sqlsrv_query($conn, $sqlPago, [$folio, $idProd, $recibo['cliente'], $rolCliente, $item['precio']]);
        }
    } else {
        $errorPago = "No hay cupo disponible para este concepto.";
    }
} elseif (isset($_SESSION['ultimo_recibo'])) {
    $ultimoRecibo = $_SESSION['ultimo_recibo'];
}

$preseleccion = isset($_GET['producto']) ? (int)$_GET['producto'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagos - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Pagos y Cuotas (PayPal)</h1>
      <p>Al confirmar el pago con PayPal se actualiza el cupo/ventas y se genera tu recibo en PDF.</p>
    </section>

    <?php if ($errorPago !== ''): ?>
      <div class="caja-aviso">
        <h3>Aviso</h3>
        <p><?= h($errorPago) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($ultimoRecibo !== null): ?>
      <div class="caja-aviso">
        <h3>Pago registrado con PayPal - Folio: <?= h($ultimoRecibo['folio']) ?></h3>
        <p><strong>Cliente:</strong> <?= h($ultimoRecibo['cliente']) ?> (<?= h($ultimoRecibo['rol']) ?>)</p>
        <p><strong>Concepto:</strong> <?= h($ultimoRecibo['concepto']) ?> — <strong>Monto:</strong> $<?= h($ultimoRecibo['monto']) ?> MXN</p>
        <p><strong>Cupo restante:</strong> <?= (int)$ultimoRecibo['cupo_restante'] ?> &nbsp;|&nbsp; <strong>Ventas acumuladas:</strong> <?= (int)$ultimoRecibo['ventas_totales'] ?></p>
        <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
          <a href="recibo_pdf.php?folio=<?= urlencode($ultimoRecibo['folio']) ?>" target="_blank" class="boton">Descargar Recibo en PDF</a>
          <a href="admin.php" class="boton-secundario">Ver en Administrador</a>
        </div>
      </div>
    <?php endif; ?>

    <section class="grid-2">
      <?php foreach ($_SESSION['productos_cuotas'] as $id => $item): ?>
        <?php if ($item['rol'] === 'participante' || $item['rol'] === 'ponente'): ?>
          <article class="tarjeta" style="<?= $preseleccion === $id ? 'border-color:#ff1e8a; border-width:2px;' : '' ?>">
            <span class="etiqueta">Perfil: <?= h($item['rol']) ?></span>
            <h3><?= h($item['nombre']) ?></h3>
            <p><?= h($item['descripcion']) ?></p>
            <p><strong>Cuota:</strong> $<?= number_format($item['precio'], 2) ?> MXN</p>
            <p><strong>Cupo disponible:</strong> <?= (int)$item['cupo'] ?> &nbsp;|&nbsp; <strong>Ventas:</strong> <?= (int)$item['ventas'] ?></p>

            <form method="post" action="pagos.php" style="margin-top:10px;">
              <input type="hidden" name="accion" value="pagar_paypal">
              <input type="hidden" name="id_producto" value="<?= (int)$id ?>">
              <input type="hidden" name="nombre_cliente" value="<?= h($_SESSION['usuario_actual']['nombre']) ?>">
              <input type="hidden" name="rol_cliente" value="<?= h($item['rol']) ?>">
              <button type="submit" class="boton" <?= (int)$item['cupo'] <= 0 ? 'disabled' : '' ?>>
                Pagar con PayPal ($<?= number_format($item['precio'], 2) ?>)
              </button>
            </form>
          </article>
        <?php endif; ?>
      <?php endforeach; ?>
    </section>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
