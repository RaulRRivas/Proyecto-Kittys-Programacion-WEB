<?php
require_once __DIR__ . '/config/conexion.php';

$mensajeRegistro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rol = trim($_POST['rol'] ?? 'participante');
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $institucion = trim($_POST['institucion'] ?? '');
    $asistencia = trim($_POST['asistencia'] ?? 'Presencial');
    $tituloPonencia = trim($_POST['titulo_ponencia'] ?? '');
    $areaTematica = trim($_POST['area_tematica'] ?? '');
    $resumen = trim($_POST['resumen'] ?? '');

    if ($nombre !== '' && $correo !== '') {
        $detalle = ($rol === 'ponente')
            ? "Ponencia: " . ($tituloPonencia !== '' ? $tituloPonencia : 'Sin titulo') . " (" . $areaTematica . ")"
            : ($institucion !== '' ? $institucion : 'Club Kittys') . " (" . $asistencia . ")";

        $_SESSION['usuario_actual'] = [
            'nombre' => $nombre,
            'correo' => $correo,
            'rol' => $rol,
            'detalle' => $detalle
        ];

        $nuevoReg = [
            'nombre' => $nombre,
            'correo' => $correo,
            'rol' => $rol,
            'detalle' => $detalle,
            'fecha' => date('Y-m-d H:i')
        ];
        $_SESSION['registros'][] = $nuevoReg;

        if ($dbConectada && $conn) {
            $sqlIns = "INSERT INTO dbo.registros (nombre, correo, rol, institucion, asistencia, titulo_ponencia, area_tematica, resumen) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $paramsIns = [$nombre, $correo, $rol, $institucion, $asistencia, $tituloPonencia, $areaTematica, $resumen];
            @sqlsrv_query($conn, $sqlIns, $paramsIns);
        }

        header("Location: pagos.php?rol=" . urlencode($rol));
        exit;
    } else {
        $mensajeRegistro = "Por favor completa al menos nombre y correo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - Proyecto Kittys</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php require_once __DIR__ . '/config/header.php'; ?>

  <main class="contenedor">
    <section class="titulo-seccion">
      <h1>Registro de Participante o Ponente</h1>
      <p>Guarda los datos en <code>$_SESSION</code> y en SQL Server 2022.</p>
    </section>

    <?php if ($mensajeRegistro !== ''): ?>
      <div class="caja-aviso">
        <p><?= h($mensajeRegistro) ?></p>
      </div>
    <?php endif; ?>

    <form class="tarjeta" method="post" action="registro.php">
      <div class="campo">
        <label for="rol">Tipo de registro</label>
        <select id="rol" name="rol">
          <option value="participante">Participante (Jugador)</option>
          <option value="ponente">Ponente (Coach / Instructor)</option>
        </select>
      </div>

      <div class="grid-2">
        <div class="campo">
          <label for="nombre">Nombre completo</label>
          <input type="text" id="nombre" name="nombre" required placeholder="Ej. Valeria Lopez">
        </div>
        <div class="campo">
          <label for="correo">Correo electronico</label>
          <input type="email" id="correo" name="correo" required placeholder="correo@ejemplo.com">
        </div>
      </div>

      <div class="tarjeta" style="margin-bottom:14px;">
        <h3>Datos de Participante</h3>
        <div class="grid-2">
          <div class="campo">
            <label for="institucion">Institucion o Club</label>
            <input type="text" id="institucion" name="institucion" placeholder="Ej. Academia Kittys">
          </div>
          <div class="campo">
            <label for="asistencia">Tipo de asistencia</label>
            <select id="asistencia" name="asistencia">
              <option value="Presencial">Presencial</option>
              <option value="Virtual">Virtual</option>
            </select>
          </div>
        </div>
      </div>

      <div class="tarjeta" style="margin-bottom:16px;">
        <h3>Datos de Ponente</h3>
        <div class="grid-2">
          <div class="campo">
            <label for="titulo_ponencia">Titulo de ponencia / clinica</label>
            <input type="text" id="titulo_ponencia" name="titulo_ponencia" placeholder="Ej. Defensa y cobertura">
          </div>
          <div class="campo">
            <label for="area_tematica">Area tematica</label>
            <select id="area_tematica" name="area_tematica">
              <option value="Defensa">Defensa</option>
              <option value="Ataque">Ataque</option>
              <option value="Armado">Armado</option>
              <option value="Preparacion Fisica">Preparacion Fisica</option>
            </select>
          </div>
        </div>
        <div class="campo">
          <label for="resumen">Resumen</label>
          <textarea id="resumen" name="resumen" rows="3" placeholder="Breve descripcion de la ponencia..."></textarea>
        </div>
      </div>

      <button type="submit" class="boton">Registrar y continuar a Pagos</button>
    </form>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
</body>
</html>
