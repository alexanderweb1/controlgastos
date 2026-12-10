<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="vistas/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="vistas/dist/css/adminlte.min.css">
  <!-- Sweetalert2-->
  <link rel="stylesheet" href="vistas/plugins/sweetalert2/sweetalert2.min.css">
  <script src="vistas/plugins/sweetalert2/sweetalert2.min.js"></script>

  <!-- DataTables -->
  <link rel="stylesheet" href="vistas/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="vistas/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="vistas/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- iconos awesome -->
  <script src="https://kit.fontawesome.com/83a26add6c.js" crossorigin="anonymous"></script>

</head>


<?php

if (isset($_SESSION["login"]) && ($_SESSION["login"] == "activo")) {

  echo '<body class="hold-transition sidebar-mini">';


  echo '<div class="wrapper">';

  include "vistas/componentes/menu.php";
  include "vistas/componentes/sidebar.php";

  //Rutas de nuestra aplicación

  if (isset($_GET["enlace"])) {
    if (
      $_GET["enlace"] == "inicio" ||
      $_GET["enlace"] == "ingresos" ||
      $_GET["enlace"] == "gastos" ||
      $_GET["enlace"] == "balances" ||
      $_GET["enlace"] == "usuarios" ||
      $_GET["enlace"] == "prestamos" ||

      $_GET["enlace"] == "salir"
    ) {
      include "vistas/componentes/" . $_GET["enlace"] . ".php";
    } else {
      include "vistas/componentes/404.php";
    }
  } else {
    include  "vistas/componentes/inicio.php";
  }

  include "vistas/componentes/footer.php";
  echo '</div>';
} else {
  if (isset($_GET["enlace"]) && $_GET["enlace"] == "registrar") {
    echo '<body class="hold-transition register-page">';
    include "vistas/componentes/registrar.php";
  } else {
    echo '<body class="hold-transition login-page">';
    include "vistas/componentes/login.php";
  }
}

?>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->


<!-- jQuery -->
<script src="vistas/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="vistas/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="vistas/dist/js/adminlte.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="vistas/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="vistas/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="vistas/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="vistas/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="vistas/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="vistas/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="vistas/plugins/jszip/jszip.min.js"></script>
<script src="vistas/plugins/pdfmake/pdfmake.min.js"></script>
<script src="vistas/plugins/pdfmake/vfs_fonts.js"></script>
<script src="vistas/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="vistas/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="vistas/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- Chart.js (antes de graficos.js) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Archivos propios-->
<?php
$enlace = $_GET["enlace"] ?? "inicio";

switch ($enlace) {
  case 'inicio':
    if (file_exists("vistas/dist/js/graficos.js")) {
      echo '<script src="vistas/dist/js/graficos.js"></script>';
    }
    if (file_exists("vistas/dist/js/plantilla.js")) {
      echo '<script src="vistas/dist/js/plantilla.js"></script>';
    }
    break;

  case 'usuarios':
    if (file_exists("vistas/dist/js/usuarios.js")) {
      echo '<script src="vistas/dist/js/usuarios.js"></script>';
    }
    break;

  case 'ingresos':
    if (file_exists("vistas/dist/js/ingresos.js")) {
      echo '<script src="vistas/dist/js/ingresos.js"></script>';
    }
    break;

  case 'gastos':
    if (file_exists("vistas/dist/js/gastos.js")) {
      echo '<script src="vistas/dist/js/gastos.js"></script>';
    }
    break;



  case 'balances':
    if (file_exists("vistas/dist/js/balances.js")) {
      echo '<script src="vistas/dist/js/balances.js"></script>';
    }
    break;

  case 'prestamos':
    if (file_exists("vistas/dist/js/prestamos.js")) {
      echo '<script src="vistas/dist/js/prestamos.js"></script>';
    }
    break;

  default:
    if (file_exists("vistas/dist/js/graficos.js")) {
      echo '<script src="vistas/dist/js/graficos.js"></script>';
    }
    if (file_exists("vistas/dist/js/plantilla.js")) {
      echo '<script src="vistas/dist/js/plantilla.js"></script>';
    }
    break;
}
?>

</body>

</html>