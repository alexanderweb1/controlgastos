<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Balance General</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="inicio">Inicio</a></li>
                        <li class="breadcrumb-item active">Balances</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

        <?php
        $sumaIngresos = controladorIngreso::ctrlSumarIngresos();
        $rawIngresos  = (float) ($sumaIngresos["totalIngresos"] ?? 0);

        $sumaGastos = controladorGasto::ctrlSumarGastos();
        $rawGastos  = (float) ($sumaGastos["totalGastos"] ?? 0);

        $sumaPrestamos = controladorPrestamo::ctrlSumarPendientes();
        $rawPrestamos  = (float) ($sumaPrestamos["totalPendiente"] ?? 0);

        $sumaPrestamos = controladorPrestamo::ctrlSumarPendientesCuenta();
        $rawPrestamos  = (float) ($sumaPrestamos["totalPendienteCuenta"] ?? 0);

        $rawBalance = $rawIngresos - $rawGastos - $rawPrestamos;

        $porcentajeGastado = $rawIngresos > 0 ? min(100, round((($rawGastos + $rawPrestamos) / $rawIngresos) * 100, 1)) : 0;


        $ingresosAll  = controladorIngreso::ctrlCargarDatosIngresos();
        $gastosAll    = controladorGasto::ctrlCargarDatosGastos();
        $prestamosAll = controladorPrestamo::ctrlCargarPrestamos();

        $movimientos = array();

        foreach ($ingresosAll as $ing) {
            $movimientos[] = array(
                "fecha"       => $ing["fecha"],
                "tipo"        => "Ingreso",
                "descripcion" => $ing["descripcion"],
                "categoria"   => $ing["categoria"],
                "monto"       => (float) $ing["monto"],
                "responsable" => $ing["responsable"] ?? "-",
            );
        }

        foreach ($gastosAll as $gas) {
            $movimientos[] = array(
                "fecha"       => $gas["fecha"],
                "tipo"        => "Gasto",
                "descripcion" => $gas["descripcion"],
                "categoria"   => $gas["categoria"],
                "responsable" => "-",
                "monto"       => (float) $gas["monto"]
            );
        }

        foreach ($prestamosAll as $pre) {
            if (($pre["estado"] ?? "") === "Pendiente" && ($pre["origen"] ?? "Cuenta") === "Cuenta") {
                $movimientos[] = array(
                    "fecha"       => $pre["fecha_prestamo"],
                    "tipo"        => "Préstamo Pendiente",
                    "descripcion" => $pre["descripcion"],
                    "categoria"   => "Préstamo",
                    "responsable" => $pre["persona"] ?? "-",
                    "monto"       => (float) $pre["monto"]
                );
            }
        }

        usort($movimientos, function ($a, $b) {
            return strcmp($b["fecha"], $a["fecha"]);
        });
        ?>

        <!-- Tarjetas de resumen -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>$<?php echo number_format($rawIngresos, 2); ?></h3>
                        <p>Total Ingresos</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <a href="ingresos" class="small-box-footer">Ver ingresos <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>$<?php echo number_format($rawGastos, 2); ?></h3>
                        <p>Total Gastos</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <a href="gastos" class="small-box-footer">Ver gastos <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>$<?php echo number_format($rawPrestamos, 2); ?></h3>
                        <p>Préstamos Pendientes</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <a href="prestamos" class="small-box-footer">Ver préstamos <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="small-box <?php echo $rawBalance >= 0 ? 'bg-info' : 'bg-warning'; ?>">
                    <div class="inner">
                        <h3>$<?php echo number_format($rawBalance, 2); ?></h3>
                        <p>Balance Disponible</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <a href="inicio" class="small-box-footer">Ir al inicio <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Barra de proporción de salidas (gastos + préstamos pendientes) vs ingresos -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Porcentaje de Ingresos Comprometidos (Gastos + Préstamos Pendientes)</h3>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    Se ha comprometido el <strong><?php echo $porcentajeGastado; ?>%</strong> del total de ingresos.
                </p>
                <div class="progress">
                    <div class="progress-bar <?php echo $porcentajeGastado > 80 ? 'bg-danger' : 'bg-info'; ?>"
                        role="progressbar"
                        style="width: <?php echo $porcentajeGastado; ?>%;"
                        aria-valuenow="<?php echo $porcentajeGastado; ?>"
                        aria-valuemin="0"
                        aria-valuemax="100">
                        <?php echo $porcentajeGastado; ?>%
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla unificada de movimientos -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detalle de Movimientos</h3>
            </div>
            <div class="card-body">
                <table id="tableBalances" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>FECHA</th>
                            <th>TIPO</th>
                            <th>DESCRIPCIÓN</th>
                            <th>CATEGORÍA</th>
                            <th>RESPONSABLE</th>
                            <th>MONTO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $mov) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($mov["fecha"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($mov["tipo"] == "Ingreso") { ?>
                                        <span class="badge badge-success">Ingreso</span>
                                    <?php } elseif ($mov["tipo"] == "Gasto") { ?>
                                        <span class="badge badge-danger">Gasto</span>
                                    <?php } else { ?>
                                        <span class="badge badge-warning">Préstamo Pendiente</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars($mov["descripcion"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($mov["categoria"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($mov["responsable"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="<?php echo $mov["tipo"] == "Ingreso" ? 'text-success font-weight-bold' : 'text-danger font-weight-bold'; ?>">
                                    <?php echo ($mov["tipo"] == "Ingreso" ? '+' : '-') . '$' . number_format($mov["monto"], 2); ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->