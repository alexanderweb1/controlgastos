<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Dashboard del sistema</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="inicio">Inicio</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">

    <?php
    $objUsuario = new contraladorUsuario();
    $dataUsuarios = $objUsuario->ctrlContarUsuarios();
    $numeroUsuarios = $dataUsuarios["numeroUsuarios"] ?? 0;

    $sumaIngresos = controladorIngreso::ctrlSumarIngresos();
    $rawIngresos  = (float) ($sumaIngresos["totalIngresos"] ?? 0);

    $sumaGastos = controladorGasto::ctrlSumarGastos();
    $rawGastos  = (float) ($sumaGastos["totalGastos"] ?? 0);

    // Solo los préstamos pendientes de Cuenta se restan del balance
    $sumaPendienteCuenta = controladorPrestamo::ctrlSumarPendientesCuenta();
    $rawPendienteCuenta  = (float) ($sumaPendienteCuenta["totalPendienteCuenta"] ?? 0);

    // La tarjeta de Préstamos en Inicio muestra todos los pendientes (Cuenta + Físico)
    $sumaPendienteTotal = controladorPrestamo::ctrlSumarPendientes();
    $rawPendienteTotal  = (float) ($sumaPendienteTotal["totalPendiente"] ?? 0);

    $rawBalance = $rawIngresos - $rawGastos - $rawPendienteCuenta;

    $totalIngresos  = number_format($rawIngresos, 2);
    $totalGastos    = number_format($rawGastos, 2);
    $totalBalance   = number_format($rawBalance, 2);
    $totalPendiente = number_format($rawPendienteTotal, 2);
    ?>

    <div class="card">
      <div class="card-body">
        <div class="row">

          <!-- Tarjeta 1: Total Ingresos -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>$<?php echo $totalIngresos; ?></h3>
                <p>Total Ingresos</p>
              </div>
              <div class="icon">
                <i class="fas fa-dollar-sign"></i>
              </div>
              <a href="ingresos" class="small-box-footer">Más información <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- Tarjeta 2: Total Gastos -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>$<?php echo $totalGastos; ?></h3>
                <p>Total Gastos</p>
              </div>
              <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
              </div>
              <a href="gastos" class="small-box-footer">Más información <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- Tarjeta 3: Préstamos (Total pendiente Cuenta + Físico) -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
              <div class="inner">
                <h3>$<?php echo $totalPendiente; ?></h3>
                <p>Préstamos Pendientes</p>
              </div>
              <div class="icon">
                <i class="fas fa-hand-holding-usd"></i>
              </div>
              <a href="prestamos" class="small-box-footer">Más información <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- Tarjeta 4: Balance (descuenta solo préstamos de Cuenta) -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>$<?php echo $totalBalance; ?></h3>
                <p>Balance</p>
              </div>
              <div class="icon">
                <i class="fas fa-wallet"></i>
              </div>
              <a href="balances" class="small-box-footer">Más información <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Fila de gráficos -->
    <div class="row mt-3"
      id="contenedorGraficosFinanzas"
      data-ingresos="<?php echo htmlspecialchars((string) $rawIngresos, ENT_QUOTES, 'UTF-8'); ?>"
      data-gastos="<?php echo htmlspecialchars((string) $rawGastos, ENT_QUOTES, 'UTF-8'); ?>"
      data-balance="<?php echo htmlspecialchars((string) max(0, $rawBalance), ENT_QUOTES, 'UTF-8'); ?>">

      <!-- Gráfico de barras: Ingresos vs Gastos -->
      <div class="col-lg-7 col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Ingresos vs. Gastos</h3>
          </div>
          <div class="card-body">
            <canvas id="graficoBarrasFinanzas" style="min-height: 260px; height: 260px; max-height: 300px; width: 100%;"></canvas>
          </div>
        </div>
      </div>

      <!-- Gráfico de dona: Distribución financiera -->
      <div class="col-lg-5 col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Resumen Proporcional</h3>
          </div>
          <div class="card-body">
            <canvas id="graficoDonaFinanzas" style="min-height: 260px; height: 260px; max-height: 300px; width: 100%;"></canvas>
          </div>
        </div>
      </div>

    </div>

  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->