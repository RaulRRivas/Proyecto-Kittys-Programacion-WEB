<?php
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
        'cliente' => $_SESSION['usuario_actual']['nombre'] ?? 'Cliente Kittys',
        'rol' => $_SESSION['usuario_actual']['rol'] ?? 'participante',
        'concepto' => 'Pase Jugador - Temporada y Clinicas',
        'monto' => '850.00',
        'metodo' => 'PayPal',
        'fecha' => date('Y-m-d H:i:s'),
        'cupo_restante' => 39,
        'ventas_totales' => 13
    ];
}

function pdf_escape($str) {
    $clean = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string)$str);
    return str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $clean);
}

$lines = [
    "ACADEMIA DE VOLEIBOL KITTYS - RECIBO DE PAGO",
    "--------------------------------------------------",
    "Folio: " . $recibo['folio'],
    "Fecha: " . $recibo['fecha'],
    "Cliente: " . $recibo['cliente'] . " (" . $recibo['rol'] . ")",
    "Concepto: " . $recibo['concepto'],
    "Monto pagado: $" . $recibo['monto'] . " MXN",
    "Metodo de pago: " . $recibo['metodo'],
    "Cupo restante: " . $recibo['cupo_restante'] . " | Ventas acumuladas: " . $recibo['ventas_totales']
];

$streamParts = ["BT", "/F1 14 Tf", "50 730 Td"];
$first = true;
foreach ($lines as $idx => $line) {
    if ($idx === 1) {
        $streamParts[] = "/F1 11 Tf";
    }
    if ($first) {
        $streamParts[] = "(" . pdf_escape($line) . ") Tj";
        $first = false;
    } else {
        $streamParts[] = "0 -24 Td (" . pdf_escape($line) . ") Tj";
    }
}
$streamParts[] = "ET";
$streamContent = implode("
", $streamParts);

$objs = [];
$objs[] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj
";
$objs[] = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj
";
$objs[] = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj
";
$objs[] = "4 0 obj << /Length " . strlen($streamContent) . " >> stream
" . $streamContent . "
endstream endobj
";
$objs[] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj
";

$pdf = "%PDF-1.4
";
$offsets = [];
foreach ($objs as $o) {
    $offsets[] = strlen($pdf);
    $pdf .= $o;
}
$xrefPos = strlen($pdf);
$pdf .= "xref
0 " . (count($objs) + 1) . "
0000000000 65535 f 
";
foreach ($offsets as $off) {
    $pdf .= sprintf("%010d 00000 n 
", $off);
}
$pdf .= "trailer << /Size " . (count($objs) + 1) . " /Root 1 0 R >>
startxref
" . $xrefPos . "
%%EOF
";

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="recibo-' . preg_replace('/[^A-Za-z0-9\-]/', '', $recibo['folio']) . '.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
exit;