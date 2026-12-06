<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuracion de conexion a SQL Server 2022 (ajustar servidor/credenciales segun tu SSMS)
$serverName = "localhost\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "ProyectoKittysDB",
    "Uid" => "",
    "Pwd" => "",
    "CharacterSet" => "UTF-8",
    "TrustServerCertificate" => true
];

$conn = null;
$dbConectada = false;

if (function_exists('sqlsrv_connect')) {
    $conn = @sqlsrv_connect($serverName, $connectionOptions);
    if ($conn) {
        $dbConectada = true;
    }
}

// Inicializar datos en $_SESSION para pruebas inmediatas en XAMPP y respaldo de sesion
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
            'detalle' => 'Club Kittys (Presencial)',
            'fecha' => date('Y-m-d H:i')
        ],
        [
            'nombre' => 'Coach Laura Mendez',
            'correo' => 'laura@ejemplo.com',
            'rol' => 'ponente',
            'detalle' => 'Clinica: Defensa Baja y Transicion',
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
        'detalle' => 'Sin registro capturado aun'
    ];
}

// Sincronizar productos/cuotas desde SQL Server 2022 si esta conectado
if ($dbConectada && $conn) {
    $sqlProd = "SELECT id_producto, nombre, tipo_perfil, precio, cupo_disponible, ventas_realizadas, descripcion FROM dbo.productos_cuotas ORDER BY id_producto";
    $stmtProd = @sqlsrv_query($conn, $sqlProd);
    if ($stmtProd) {
        $listaSql = [];
        while ($row = sqlsrv_fetch_array($stmtProd, SQLSRV_FETCH_ASSOC)) {
            $idP = (int)$row['id_producto'];
            $listaSql[$idP] = [
                'id' => $idP,
                'nombre' => $row['nombre'],
                'rol' => $row['tipo_perfil'],
                'precio' => (float)$row['precio'],
                'cupo' => (int)$row['cupo_disponible'],
                'ventas' => (int)$row['ventas_realizadas'],
                'descripcion' => $row['descripcion'] ?? ''
            ];
        }
        if (!empty($listaSql)) {
            $_SESSION['productos_cuotas'] = $listaSql;
        }
        sqlsrv_free_stmt($stmtProd);
    }
}

function h($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}
?>
