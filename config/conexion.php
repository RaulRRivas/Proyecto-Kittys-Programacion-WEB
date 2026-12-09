<?php
// Conexion a MySQL de XAMPP (proyecto_kittys_db) + sincronizacion con $_SESSION para Proyecto Kittys
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbHost = "127.0.0.1";
$dbUser = "root";
$dbPass = "";
$dbName = "proyecto_kittys_db";
$dbPort = 3306;

$conn = null;
$dbConectada = false;

if (function_exists('mysqli_connect')) {
    $conn = @mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    if ($conn) {
        mysqli_set_charset($conn, "utf8mb4");
        $dbConectada = true;
    }
}

if (!isset($_SESSION['productos_cuotas'])) {
    $_SESSION['productos_cuotas'] = [
        1 => [
            'id' => 1,
            'nombre' => 'Pase Jugador - Temporada y Clinicas',
            'rol' => 'participante',
            'precio' => 850.00,
            'cupo' => 40,
            'ventas' => 12,
            'descripcion' => 'Clinicas en cancha, partidos de fogueo y credencial oficial.'
        ],
        2 => [
            'id' => 2,
            'nombre' => 'Acreditacion Coach / Ponente',
            'rol' => 'ponente',
            'precio' => 450.00,
            'cupo' => 15,
            'ventas' => 4,
            'descripcion' => 'Espacio para clinica tecnica, sala tactica y constancia.'
        ],
        3 => [
            'id' => 3,
            'nombre' => 'Jersey Oficial Kittys Rosa/Negro',
            'rol' => 'producto',
            'precio' => 650.00,
            'cupo' => 25,
            'ventas' => 8,
            'descripcion' => 'Jersey oficial de la academia con diseno rosa y negro.'
        ]
    ];
}

if (!isset($_SESSION['registros'])) {
    $_SESSION['registros'] = [
        [
            'nombre' => 'Sofia Martinez',
            'correo' => 'sofia@ejemplo.com',
            'rol' => 'participante',
            'detalle' => 'Academia Kittys (Presencial)',
            'fecha' => date('Y-m-d H:i')
        ],
        [
            'nombre' => 'Coach Laura Mendez',
            'correo' => 'laura@ejemplo.com',
            'rol' => 'ponente',
            'detalle' => 'Coach / Clinica: Defensa de campo y cobertura (Defensa)',
            'fecha' => date('Y-m-d H:i')
        ]
    ];
}

if (!isset($_SESSION['pagos'])) {
    $_SESSION['pagos'] = [];
}

if (!isset($_SESSION['usuario_actual'])) {
    $_SESSION['usuario_actual'] = [
        'nombre' => 'Invitado Kittys',
        'correo' => 'invitado@kittys.mx',
        'rol' => 'participante',
        'rol_sesion' => 'usuario',
        'detalle' => 'Sin registro capturado aun'
    ];
} elseif (!isset($_SESSION['usuario_actual']['rol_sesion'])) {
    $_SESSION['usuario_actual']['rol_sesion'] = 'usuario';
}

if (!isset($_SESSION['equipo_vnl'])) {
    $_SESSION['equipo_vnl'] = [
        [
            'slot' => 'P4 - Delantera Izquierda',
            'zona' => 'delantera',
            'nombre' => 'Fili',
            'dorsal' => '7',
            'rol' => 'Atacante Receptor',
            'foto' => 'img/equipo/fili-7.jpg'
        ],
        [
            'slot' => 'P3 - Delantera Centro',
            'zona' => 'delantera',
            'nombre' => 'Antuan',
            'dorsal' => '21',
            'rol' => 'Central',
            'foto' => 'img/equipo/antuan-21.jpg'
        ],
        [
            'slot' => 'P2 - Delantera Derecha',
            'zona' => 'delantera',
            'nombre' => 'Raul',
            'dorsal' => '22',
            'rol' => 'Opuesto',
            'foto' => 'img/equipo/raul-22.jpg'
        ],
        [
            'slot' => 'P5 - Zaguera Izquierda',
            'zona' => 'zaguera',
            'nombre' => 'Ichi',
            'dorsal' => '1',
            'rol' => 'Atacante Receptor',
            'foto' => 'img/equipo/ichi-1.jpg'
        ],
        [
            'slot' => 'P6 - Zaguera Centro',
            'zona' => 'zaguera',
            'nombre' => 'Cris',
            'dorsal' => '2',
            'rol' => 'Libero',
            'foto' => 'img/equipo/cris-2.jpg'
        ],
        [
            'slot' => 'P1 - Zaguera Derecha',
            'zona' => 'zaguera',
            'nombre' => 'Rodri',
            'dorsal' => '12',
            'rol' => 'Colocador',
            'foto' => 'img/equipo/rodri-12.jpg'
        ]
    ];
}

// Sincronizar productos/cuotas, registros y pagos desde MySQL si esta conectado
if ($dbConectada && $conn) {
    $resProd = @mysqli_query($conn, "SELECT id_producto, nombre, tipo_perfil, precio, cupo_disponible, ventas_realizadas, descripcion FROM productos_cuotas ORDER BY id_producto ASC");
    if ($resProd) {
        $listaDb = [];
        while ($row = mysqli_fetch_assoc($resProd)) {
            $idP = (int)$row['id_producto'];
            $listaDb[$idP] = [
                'id' => $idP,
                'nombre' => $row['nombre'],
                'rol' => $row['tipo_perfil'],
                'precio' => (float)$row['precio'],
                'cupo' => (int)$row['cupo_disponible'],
                'ventas' => (int)$row['ventas_realizadas'],
                'descripcion' => $row['descripcion'] ?? ''
            ];
        }
        if (!empty($listaDb)) {
            $_SESSION['productos_cuotas'] = $listaDb;
        }
        mysqli_free_result($resProd);
    }

    $resReg = @mysqli_query($conn, "SELECT nombre, correo, rol, institucion, asistencia, titulo_ponencia, area_tematica, fecha_registro FROM registros ORDER BY id_registro ASC");
    if ($resReg) {
        $listaReg = [];
        while ($r = mysqli_fetch_assoc($resReg)) {
            $det = ($r['rol'] === 'ponente')
                ? "Coach / Clinica: " . ($r['titulo_ponencia'] ?: 'Entrenamiento general') . " (" . ($r['area_tematica'] ?: '') . ")"
                : ($r['institucion'] ?: 'Academia Kittys') . " (" . ($r['asistencia'] ?: 'Presencial') . ")";
            $listaReg[] = [
                'nombre' => $r['nombre'],
                'correo' => $r['correo'],
                'rol' => $r['rol'],
                'detalle' => $det,
                'fecha' => substr((string)$r['fecha_registro'], 0, 16)
            ];
        }
        if (!empty($listaReg)) {
            $_SESSION['registros'] = $listaReg;
        }
        mysqli_free_result($resReg);
    }

    $resPag = @mysqli_query($conn, "SELECT id_pago, folio, order_id, id_producto, nombre_cliente, correo_paypal, rol_cliente, cantidad_unidades, monto, metodo_pago, fecha_pago FROM pagos ORDER BY id_pago ASC");
    if ($resPag) {
        $listaPag = [];
        while ($pg = mysqli_fetch_assoc($resPag)) {
            $idPagoRow = (int)$pg['id_pago'];
            $itemsRow = [];
            $resDet = @mysqli_query($conn, "SELECT id_producto, nombre_producto, cantidad, precio_unitario, subtotal FROM detalle_pagos WHERE id_pago = " . $idPagoRow . " ORDER BY id_detalle ASC");
            if ($resDet) {
                while ($d = mysqli_fetch_assoc($resDet)) {
                    $itemsRow[] = [
                        'id_producto' => (int)($d['id_producto'] ?? 0),
                        'nombre' => $d['nombre_producto'],
                        'cantidad' => (int)$d['cantidad'],
                        'precio_unitario' => number_format((float)$d['precio_unitario'], 2, '.', ''),
                        'subtotal' => number_format((float)$d['subtotal'], 2, '.', ''),
                        'cupo_restante' => isset($_SESSION['productos_cuotas'][(int)$d['id_producto']]) ? (int)$_SESSION['productos_cuotas'][(int)$d['id_producto']]['cupo'] : 0,
                        'ventas_totales' => isset($_SESSION['productos_cuotas'][(int)$d['id_producto']]) ? (int)$_SESSION['productos_cuotas'][(int)$d['id_producto']]['ventas'] : 0
                    ];
                }
                mysqli_free_result($resDet);
            }

            $conceptoStr = !empty($itemsRow)
                ? implode(' | ', array_map(function($x) { return $x['nombre'] . ' (x' . $x['cantidad'] . ')'; }, $itemsRow))
                : 'Concepto Kittys';

            $listaPag[] = [
                'folio' => $pg['folio'],
                'order_id' => $pg['order_id'] ?: $pg['folio'],
                'id_producto' => (int)($pg['id_producto'] ?? 0),
                'concepto' => $conceptoStr,
                'items' => $itemsRow,
                'cantidad' => (int)($pg['cantidad_unidades'] ?? 1),
                'precio_unitario' => !empty($itemsRow) ? $itemsRow[0]['precio_unitario'] : number_format((float)$pg['monto'], 2, '.', ''),
                'monto' => number_format((float)$pg['monto'], 2, '.', ''),
                'moneda' => 'MXN',
                'cliente' => $pg['nombre_cliente'],
                'correo_paypal' => $pg['correo_paypal'] ?: 'PayPal Sandbox',
                'rol' => $pg['rol_cliente'],
                'metodo' => $pg['metodo_pago'] ?: 'PayPal',
                'fecha' => substr((string)$pg['fecha_pago'], 0, 16)
            ];
        }
        if (!empty($listaPag)) {
            $_SESSION['pagos'] = $listaPag;
        }
        mysqli_free_result($resPag);
    }
}

function esAdmin() {
    return (($_SESSION['usuario_actual']['rol_sesion'] ?? 'usuario') === 'admin');
}

function h($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}
?>