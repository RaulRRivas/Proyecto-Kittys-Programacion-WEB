# Guia Explicativa para Presentacion - Proyecto Kittys

Esta guia resume que explicar en cada modulo durante la exposicion, el flujo recomendado de demostracion y las respuestas a preguntas tecnicas frecuentes.

---

## 1. Guion de Demostracion Paso a Paso

### Paso 1: Inicio y Arquitectura Dual (`index.php`)
- **Que mostrar:** El banner principal, el slider de avisos (botones *Anterior* / *Siguiente* y puntos indicadores) y las tarjetas de *Cuotas y Productos Activos*.
- **Que explicar:**
  - En la barra superior se muestra la **Sesion activa**, el **Tipo de sesion** (`usuario` o `admin`) y el estado de conexion con **MySQL (`proyecto_kittys_db`)**.
  - Si MySQL esta activo, los precios, cupos y ventas se sincronizan directamente desde la tabla `productos_cuotas`; si no hay servidor de BD encendido, el sistema sigue operando sin interrupciones mediante `$_SESSION`.

### Paso 2: Control de Roles (`usuario` vs `admin`)
- **Que mostrar:** Cambiar en la barra superior de **Sesion Usuario** a **Sesion Admin**.
- **Que explicar:**
  - El rol se guarda en `$_SESSION['usuario_actual']['rol_sesion']` desde `config/header.php` y se valida en el servidor con la funcion `esAdmin()`.
  - Como `usuario`, se puede navegar, filtrar, registrarse y pagar; como `admin`, se habilita la edicion de la alineacion en `equipo.php` y las operaciones CRUD de escritura en `admin.php`.

### Paso 3: Consultas, Filtros y Documentos (`programa.php`, `ponencias.php`, `memoria.php`)
- **Que mostrar:**
  - En `programa.php`: filtrar actividades por **Dia**, **Tipo** y **Cancha / Sala** usando parametros `$_GET`.
  - En `ponencias.php`: seleccionar distintas clinicas para actualizar el panel de detalle (`?id=`).
  - En `memoria.php`: filtrar los reglamentos y manuales PDF por ano y categoria, y abrir un PDF de la carpeta `docs/`.

### Paso 4: Registro con Validacion RegEx (`registro.php`)
- **Que mostrar:**
  - Alternar el selector entre **Participante (Jugador)** y **Coach / Instructor** para ver como el formulario oculta o muestra secciones dinamicamente.
  - Probar un nombre con numeros o un correo mal formado para mostrar la validacion con expresiones regulares tanto en JavaScript como en PHP (`preg_match` y `filter_var`).
  - Completar un registro valido y verificar como redirige a `pagos.php` con el usuario ya activo en la sesion.

### Paso 5: Carrito Multi-Producto, PayPal y Recibo PDF (`pagos.php` + `recibo_pdf.php`)
- **Que mostrar:**
  - Agregar varias unidades de distintos conceptos al carrito (por ejemplo, 1 *Pase Jugador* y 2 *Jerseys Oficiales*), modificar cantidades y ver el calculo de subtotales y total.
  - Abrir el modal de **PayPal Checkout**, completar el pago y mostrar el comprobante aprobado con folio `KTS-AAAAMMDD-XXXX`.
  - Hacer clic en **Descargar Recibo en PDF** (`recibo_pdf.php`) para mostrar el PDF generado dinamicamente.
- **Que explicar:**
  - Al confirmar el pago, el servidor descuenta `cupo_disponible`, suma `ventas_realizadas` en `productos_cuotas`, guarda el encabezado de la orden en `pagos` y registra cada linea del carrito en `detalle_pagos`.

### Paso 6: Panel Administrador CRUD (`admin.php`) y Base de Datos
- **Que mostrar:**
  - Las 3 tarjetas superiores de **Consulta General** (Registros Capturados, Unidades Vendidas e Ingresos Acumulados).
  - Crear una nueva cuota o producto, editar precio/cupo de uno existente y editar o eliminar un registro.
  - Abrir **phpMyAdmin** (`proyecto_kittys_db`) para confirmar que los registros, productos, pagos y detalles quedaron almacenados en las tablas.

---

## 2. Seguridad y Buenas Practicas Implementadas

- **Prevencion de Inyeccion SQL (SQLi):** Todas las operaciones `INSERT`, `UPDATE` y `DELETE` en `registro.php`, `pagos.php` y `admin.php` utilizan consultas preparadas (`mysqli_prepare` + `mysqli_stmt_bind_param`).
- **Prevencion de Cross-Site Scripting (XSS):** Toda impresion de datos dinamicos en HTML pasa por la funcion `h()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
- **Control de Acceso en Servidor:** Aunque se envie una peticion `POST` directa a `equipo.php` o `admin.php`, el servidor verifica `esAdmin()` antes de modificar datos.
- **Validacion de Inventario en Compra:** Antes de cerrar una compra en `pagos.php`, se valida que las unidades solicitadas no superen el `cupo_disponible` actual de cada articulo.

---

## 3. Esquema Relacional de `proyecto_kittys_db`

1. **`productos_cuotas`**: Catalogo maestro de pases, acreditaciones y productos (`id_producto`, `nombre`, `tipo_perfil`, `precio`, `cupo_disponible`, `ventas_realizadas`, `descripcion`).
2. **`registros`**: Padron de alumnos y coaches inscritos (`id_registro`, `nombre`, `correo`, `rol`, `institucion`, `asistencia`, `titulo_ponencia`, `area_tematica`, `resumen`, `fecha_registro`).
3. **`pagos`**: Encabezado de transacciones aprobadas (`id_pago`, `folio`, `order_id`, `id_producto`, `nombre_cliente`, `correo_paypal`, `rol_cliente`, `cantidad_unidades`, `monto`, `metodo_pago`, `fecha_pago`).
4. **`detalle_pagos`**: Lineas individuales por cada articulo adquirido dentro de un pago (`id_detalle`, `id_pago`, `id_producto`, `nombre_producto`, `cantidad`, `precio_unitario`, `subtotal`).
