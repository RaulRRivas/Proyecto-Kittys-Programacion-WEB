Proyecto Kittys — Plataforma Web & Sandbox de Academia de Voleibol

AVISO IMPORTANTE (ENTORNO SANDBOX / PRUEBA):

Este proyecto es una aplicación de práctica / sandbox desarrollada con fines académicos y de demostración técnica. No es un sitio comercial real, no procesa dinero verdadero (los pagos funcionan con PayPal Sandbox / simulación) y los datos, folios, eventos y registros incluidos son ficticios o de prueba.

¿De qué trata la página?

Proyecto Kittys es un sistema web diseñado para gestionar las actividades de una academia ficticia de voleibol (Academia de Voleibol Kittys, ambientada en Torreón, Coahuila). Permite a jugadores y entrenadores (coaches) consultar información deportiva, registrarse, adquirir pases o equipamiento mediante un carrito de compras con PayPal en modo pruebas y generar comprobantes en PDF, además de contar con un panel de administración con control de roles.

 Tecnologías y herramientas utilizadas

Frontend (Estructura, Estilos e Interactividad):

HTML5 semántico.

CSS3 responsivo (Flexbox, CSS Grid, Media Queries) sin frameworks externos pesados.

JavaScript (Vanilla JS) centralizado para validación de formularios con expresiones regulares (RegEx), slider/carrusel interactivo y manipulación dinámica del DOM.

Backend y Persistencia:

PHP 8+ con manejo de estado y control de acceso mediante sesiones ($_SESSION).

SQL Server 2022 (con respaldo automático en sesión por si el servidor de base de datos no está encendido al probar).

XML para estructuración de datos auxiliares.

Pagos y Documentos:

PayPal JS SDK (Modo Sandbox) + flujo de checkout de prueba con carrito multi-producto.

Generación dinámica de PDF (%PDF-1.4) nativo en PHP para emitir recibos de pago con folio sin depender de librerías externas complejas.

Funcionalidades principales

Vistas informativas y deportivas:

Inicio (index.php): Presentación de la academia y slider/carrusel interactivo.

Programa (programa.php) y Ponencias/Clínicas (ponencias.php): Calendario de entrenamientos, horarios y clínicas técnicas.

Equipo Oficial (equipo.php): Cancha interactiva estilo VNL con alineación titular (editable únicamente por el administrador).

Memoria y Documentos (memoria.php): Descarga de reglamentos, manuales técnicos y memorias en PDF.

Registro con validación RegEx (registro.php):

Registro diferenciado para Participante (Jugador) o Coach / Instructor con validaciones en cliente (JS) y servidor (PHP).

Carrito de Compras y Pagos con PayPal Sandbox (pagos.php):

Permite agregar múltiples unidades de distintos productos o cuotas al carrito, calcular totales, descontar cupo/inventario, sumar ventas y autorizar el pago en modo Sandbox.

Recibo de Pago en PDF (recibo_pdf.php):

Genera y descarga al instante un comprobante PDF con folio único, detalle de los conceptos comprados y datos de la transacción de prueba.

Control de Sesiones y Panel CRUD (admin.php):

Diferenciación entre Sesión Usuario (solo consulta) y Sesión Admin (permite Crear, Leer, Actualizar y Eliminar productos, cuotas, inventario y registros).

Cómo instalar y usar el programa en local

Requisitos previos

XAMPP (con Apache y PHP 8+) o cualquier servidor local compatible con PHP.

(Opcional) SQL Server 2022 con los drivers sqlsrv habilitados en PHP. (Nota: Si no tienes SQL Server activo, el sistema funciona automáticamente usando $_SESSION para que puedas probar todas las funciones sin errores).

Pasos para ejecutarlo

Clona o descarga el repositorio dentro de la carpeta pública de tu servidor local:

C:\xampp\htdocs\ProyectoKittys


Inicia el servidor:

Abre el XAMPP Control Panel y haz clic en Start en Apache.

(Opcional) Configura la base de datos:

Ejecuta el script sql/proyecto_kittys_db.sql en SQL Server Management Studio (SSMS) y verifica las credenciales en config/conexion.php.

Abre el proyecto en tu navegador:

Entra a:

http://localhost/ProyectoKittys/


(No lo abras haciendo doble clic directo como file:///... porque el navegador no ejecutará el código PHP).

 Guía rápida de pruebas (Modo Sandbox)

Probar permisos de Usuario vs. Admin:

En la barra de navegación superior puedes alternar entre Sesión Usuario y Sesión Admin.

Como Usuario, admin.php y equipo.php funcionan en modo de solo lectura.

Como Admin, se habilitan los formularios para crear, editar o borrar productos, ajustar inventario/cupo y modificar la alineación del equipo.

Probar el Carrito y PayPal Sandbox:

Ve a Pagos (pagos.php), elige unidades de una o varias cuotas/productos y agrégalas al carrito.

Haz clic en Pagar Carrito con PayPal.

Usa las credenciales de prueba precargadas (o el botón Sandbox) para autorizar el pago ficticio.

Al finalizar, descarga tu comprobante en Descargar Recibo en PDF y verifica en admin.php cómo se descontó el cupo y aumentaron las ventas.

 Estructura del proyecto

ProyectoKittys/
├── config/          # Conexión a BD, manejo de $_SESSION, header y footer compartidos
├── css/             # Hojas de estilo responsivas
├── docs/            # Documentos PDF estáticos (manual técnico, reglamento, memoria)
├── img/             # Logotipos y fotografías del equipo
├── js/              # Script principal (validaciones RegEx, slider, manipulación del DOM)
├── sql/             # Script de creación y datos iniciales para SQL Server 2022
├── xml/             # Archivo de datos XML
├── index.php        # Página principal
├── registro.php     # Formulario de registro de jugadores y coaches
├── pagos.php        # Carrito de compras e integración PayPal Sandbox
├── recibo_pdf.php   # Generador dinámico de recibos en PDF
├── equipo.php       # Cancha oficial y gestión de plantilla
├── admin.php        # Panel administrativo con CRUD protegido por rol
├── programa.php     # Horarios y programa de entrenamientos
├── ponencias.php    # Clínicas y ponencias técnicas
└── memoria.php      # Repositorio de documentos descargables
