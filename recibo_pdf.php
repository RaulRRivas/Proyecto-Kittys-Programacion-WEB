<?php
// Genera y descarga el recibo de pago en formato PDF (%PDF-1.4) con diseno institucional Kittys
require_once __DIR__ . '/config/conexion.php';

$folioBuscado = $_GET['folio'] ?? '';
$recibo = null;

if (!empty($_SESSION['pagos'])) {
    foreach ($_SESSION['pagos'] as $p) {
        if ($folioBuscado === '' || $p['folio'] === $folioBuscado) {
            $recibo = $p;
        }
    }
}

if (!$recibo) {
    $recibo = [
        'folio' => 'KTS-DEMO-0001',
        'order_id' => 'PP-DEMO-0001',
        'cliente' => $_SESSION['usuario_actual']['nombre'] ?? 'Cliente Kittys',
        'correo_paypal' => 'comprador-kittys@sandbox.paypal.com',
        'rol' => $_SESSION['usuario_actual']['rol'] ?? 'participante',
        'concepto' => 'Pase Jugador - Temporada y Clinicas',
        'cantidad' => 1,
        'precio_unitario' => '850.00',
        'monto' => '850.00',
        'moneda' => 'MXN',
        'metodo' => 'PayPal Sandbox Checkout',
        'fecha' => date('Y-m-d H:i:s'),
        'cupo_restante' => 39,
        'ventas_totales' => 13
    ];
}

function pdf_escape($str) {
    $clean = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string)$str);
    if ($clean === false) {
        $clean = preg_replace('/[^\x20-\x7E]/', '', (string)$str);
    }
    return str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $clean);
}

$cant = (int)($recibo['cantidad'] ?? 1);
$unit = number_format((float)($recibo['precio_unitario'] ?? $recibo['monto']), 2);
$total = number_format((float)$recibo['monto'], 2);
$moneda = $recibo['moneda'] ?? 'MXN';

// Construccion de vectores y texto PDF con paleta Kittys:
// Negro: 0.067 0.067 0.067 | Rosa: 1.000 0.118 0.541 | Dorado: 0.961 0.718 0.000 | Gris claro: 0.957 0.957 0.965
$ops = [];

// 1) Encabezado superior oscuro + franjas rosa y dorada
$ops[] = "0.067 0.067 0.067 rg 0 672 612 120 re f";
$ops[] = "1.000 0.118 0.541 rg 0 666 612 6 re f";
$ops[] = "0.961 0.718 0.000 rg 0 662 612 4 re f";

$ops[] = "BT";
$ops[] = "0.961 0.718 0.000 rg /F2 9 Tf 45 760 Td (" . pdf_escape("ACADEMIA DE VOLEIBOL KITTYS  |  COMPROBANTE OFICIAL DE PAGO") . ") Tj";
$ops[] = "1 1 1 rg /F2 21 Tf 0 -26 Td (" . pdf_escape("Recibo de Pago PayPal") . ") Tj";
$ops[] = "0.90 0.90 0.92 rg /F1 10 Tf 0 -20 Td (" . pdf_escape("Sede: YMCA, Torreon, Coahuila  |  Ciclo Oficial: 15 de enero al 18 de agosto del 2027") . ") Tj";
$ops[] = "0.961 0.718 0.000 rg /F2 9.5 Tf 0 -18 Td (" . pdf_escape("Folio: " . $recibo['folio'] . "    |    ID Transaccion PayPal: " . ($recibo['order_id'] ?? 'N/A')) . ") Tj";
$ops[] = "ET";

// 2) Tarjeta 1: Datos de la Operacion y del Cliente
$ops[] = "0.957 0.957 0.965 rg 0.83 0.83 0.85 RG 1 w 45 505 522 135 re B";
$ops[] = "1.000 0.118 0.541 rg 45 505 6 135 re f";

$ops[] = "BT";
$ops[] = "0.067 0.067 0.067 rg /F2 12 Tf 62 618 Td (" . pdf_escape("1. Datos del Cliente y de la Operacion") . ") Tj";
$ops[] = "0.15 0.15 0.18 rg /F1 10.5 Tf 0 -22 Td (" . pdf_escape("Cliente / Titular: " . $recibo['cliente'] . "   (Perfil: " . ucfirst($recibo['rol']) . ")") . ") Tj";
$ops[] = "0 -18 Td (" . pdf_escape("Cuenta PayPal Pagadora: " . ($recibo['correo_paypal'] ?? 'PayPal Sandbox')) . ") Tj";
$ops[] = "0 -18 Td (" . pdf_escape("Metodo de Pago: " . $recibo['metodo']) . ") Tj";
$ops[] = "0 -18 Td (" . pdf_escape("Fecha y Hora de Captura: " . $recibo['fecha']) . ") Tj";
$ops[] = "0.00 0.50 0.22 rg /F2 10 Tf 0 -20 Td (" . pdf_escape("Estado de Transaccion: APROBADO / COMPLETADO") . ") Tj";
$ops[] = "ET";

// 3) Tarjeta 2: Desglose del Concepto Pagado
$ops[] = "0.957 0.957 0.965 rg 0.83 0.83 0.85 RG 1 w 45 365 522 122 re B";
$ops[] = "0.961 0.718 0.000 rg 45 365 6 122 re f";

$ops[] = "BT";
$ops[] = "0.067 0.067 0.067 rg /F2 12 Tf 62 465 Td (" . pdf_escape("2. Desglose de Cuota / Producto") . ") Tj";
$ops[] = "0.15 0.15 0.18 rg /F1 10.5 Tf 0 -22 Td (" . pdf_escape("Concepto: " . $recibo['concepto']) . ") Tj";
$ops[] = "0 -18 Td (" . pdf_escape("Cantidad: " . $cant . " unidad(es)   |   Precio Unitario: $" . $unit . " " . $moneda) . ") Tj";
$ops[] = "0 -18 Td (" . pdf_escape("Inventario actualizado -> Cupo restante: " . $recibo['cupo_restante'] . "  |  Ventas acumuladas: " . $recibo['ventas_totales']) . ") Tj";
$ops[] = "ET";

// 4) Caja destacada de Total Pagado
$ops[] = "0.067 0.067 0.067 rg 45 290 522 55 re f";
$ops[] = "1.000 0.118 0.541 rg 45 290 8 55 re f";

$ops[] = "BT";
$ops[] = "0.961 0.718 0.000 rg /F2 11 Tf 66 322 Td (" . pdf_escape("TOTAL PAGADO Y ACREDITADO") . ") Tj";
$ops[] = "1 1 1 rg /F2 18 Tf 0 -22 Td (" . pdf_escape("$" . $total . " " . $moneda) . ") Tj";
$ops[] = "ET";

// 5) Nota de validez
$ops[] = "BT";
$ops[] = "0.35 0.35 0.40 rg /F1 9.5 Tf 45 255 Td (" . pdf_escape("Conserva este comprobante digital o impreso para validar tu acceso a clinicas, entrenamientos o entrega") . ") Tj";
$ops[] = "0 -14 Td (" . pdf_escape("de equipamiento oficial en la Academia de Voleibol Kittys (YMCA, Torreon, Coahuila).") . ") Tj";
$ops[] = "ET";

// 6) Pie de pagina oscuro con franja dorada
$ops[] = "0.067 0.067 0.067 rg 0 0 612 38 re f";
$ops[] = "0.961 0.718 0.000 rg 0 38 612 3 re f";
$ops[] = "BT";
$ops[] = "1 1 1 rg /F1 8.5 Tf 45 15 Td (" . pdf_escape("Proyecto Kittys - Comprobante Generado Automaticamente | YMCA, Torreon, Coahuila") . ") Tj";
$ops[] = "0.961 0.718 0.000 rg /F2 8.5 Tf 430 15 Td (" . pdf_escape("Folio: " . $recibo['folio']) . ") Tj";
$ops[] = "ET";

$streamContent = implode("\n", $ops);

$objs = [];
$objs[] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
$objs[] = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n";
$objs[] = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> >> endobj\n";
$objs[] = "4 0 obj << /Length " . strlen($streamContent) . " >> stream\n" . $streamContent . "\nendstream endobj\n";
$objs[] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n";
$objs[] = "6 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> endobj\n";

$pdf = "%PDF-1.4\n";
$offsets = [];
foreach ($objs as $o) {
    $offsets[] = strlen($pdf);
    $pdf .= $o;
}
$xrefPos = strlen($pdf);
$pdf .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
foreach ($offsets as $off) {
    $pdf .= sprintf("%010d 00000 n \n", $off);
}
$pdf .= "trailer << /Size " . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefPos . "\n%%EOF\n";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="recibo-' . preg_replace('/[^A-Za-z0-9_-]/', '', $recibo['folio']) . '.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
exit;
?>