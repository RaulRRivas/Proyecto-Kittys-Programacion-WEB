<?php
// Registro de alumno/participante o coach en PHP ($_SESSION y MySQL proyecto_kittys_db) con validacion RegEx
require_once __DIR__ . '/config/conexion.php';

$mensajeRegistro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['accion_sesion'])) {
    $rol = trim($_POST['rol'] ?? 'participante');
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $institucion = trim($_POST['institucion'] ?? '');
    $asistencia = trim($_POST['asistencia'] ?? 'Presencial');
    $tituloPonencia = trim($_POST['titulo_ponencia'] ?? '');
    $areaTematica = trim($_POST['area_tematica'] ?? '');
    $resumen = trim($_POST['resumen'] ?? '');

    $nombreValido = preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñüÜ\s.\'-]{2,80}$/u', $nombre);
    $correoValido = filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;

    if ($nombreValido && $correoValido) {
        $detalle = ($rol === 'ponente')
            ? "Coach / Clinica: " . ($tituloPonencia !== '' ? $tituloPonencia : 'Entrenamiento general') . " (" . $areaTematica . ")"
            : ($institucion !== '' ? $institucion : 'Academia Kittys') . " (" . $asistencia . ")";

        $rolSesionActual = $_SESSION['usuario_actual']['rol_sesion'] ?? 'usuario';
        $_SESSION['usuario_actual'] = [
            'nombre' => $nombre,
            'correo' => $correo,
            'rol' => $rol,
            'rol_sesion' => $rolSesionActual,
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
            $stmt = @mysqli_prepare(
                $conn,
                "INSERT INTO registros (nombre, correo, rol, institucion, asistencia, titulo_ponencia, area_tematica, resumen) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssssss", $nombre, $correo, $rol, $institucion, $asistencia, $tituloPonencia, $areaTematica, $resumen);
                @mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        header("Location: pagos.php?rol=" . urlencode($rol));
        exit;
    } else {
        $mensajeRegistro = "Revisa tu nombre (sin numeros raros) y un correo electronico valido.";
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
      <h1>Registro de Participante o coach</h1>
      <p>Guarda los datos en la sesion y en MySQL (<code>proyecto_kittys_db</code>).</p>
    </section>

    <?php if ($mensajeRegistro !== ''): ?>
      <div class="caja-aviso">
        <p><?= h($mensajeRegistro) ?></p>
      </div>
    <?php endif; ?>

    <form id="form-registro" class="tarjeta" method="post" action="registro.php" novalidate>
      <div class="campo">
        <label for="rol">Tipo de registro</label>
        <select id="rol" name="rol">
          <option value="participante">Participante (Jugador)</option>
          <option value="ponente">Coach / Instructor</option>
        </select>
      </div>

      <div class="grid-2">
        <div class="campo">
          <label for="nombre">Nombre completo</label>
          <input type="text" id="nombre" name="nombre" required placeholder="Ej. Juan Carlos">
          <span id="err-nombre" class="error-campo"></span>
        </div>
        <div class="campo">
          <label for="correo">Correo electronico</label>
          <input type="email" id="correo" name="correo" required placeholder="correo@ejemplo.com">
          <span id="err-correo" class="error-campo"></span>
        </div>
      </div>

      <div id="seccion-participante" class="tarjeta" style="margin-bottom:14px;">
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

      <div id="seccion-ponente" class="tarjeta oculto" style="margin-bottom:16px;">
        <h3>Datos de coach</h3>
        <div class="grid-2">
          <div class="campo">
            <label for="titulo_ponencia">Titulo de ponencia / clinica</label>
            <input type="text" id="titulo_ponencia" name="titulo_ponencia" placeholder="Ej. Defensa y cobertura">
          </div>
          <div class="campo">
            <label for="area_tematica">Area especialidad</label>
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
          <textarea id="resumen" name="resumen" rows="3" placeholder="Breve descripcion de sus entrenamientos..."></textarea>
        </div>
      </div>

      <button type="submit" class="boton">Registrar y continuar a Pagos</button>
    </form>
  </main>

  <?php require_once __DIR__ . '/config/footer.php'; ?>
  <script>
    (function() {
      const selRol = document.getElementById("rol");
      const secPart = document.getElementById("seccion-participante");
      const secPon = document.getElementById("seccion-ponente");
      const form = document.getElementById("form-registro");
      const reNom = /^[A-Za-zÁÉÍÓÚáéíóúÑñüÜ\s.\'-]{2,80}$/;
      const reCor = /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/;

      function toggleRol() {
        if (!selRol || !secPart || !secPon) return;
        if (selRol.value === "ponente") {
          secPart.classList.add("oculto");
          secPon.classList.remove("oculto");
        } else {
          secPon.classList.add("oculto");
          secPart.classList.remove("oculto");
        }
      }
      if (selRol) selRol.addEventListener("change", toggleRol);
      toggleRol();

      if (form) {
        form.addEventListener("submit", function(e) {
          const nom = (document.getElementById("nombre").value || "").trim();
          const cor = (document.getElementById("correo").value || "").trim();
          const errNom = document.getElementById("err-nombre");
          const errCor = document.getElementById("err-correo");
          if (errNom) errNom.textContent = "";
          if (errCor) errCor.textContent = "";
          let ok = true;
          if (!reNom.test(nom)) {
            if (errNom) errNom.textContent = "Nombre invalido (min. 2 letras).";
            ok = false;
          }
          if (!reCor.test(cor)) {
            if (errCor) errCor.textContent = "Correo electronico invalido.";
            ok = false;
          }
          if (!ok) e.preventDefault();
        });
      }
    })();
  </script>
</body>
</html>