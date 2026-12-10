<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Administrar de Préstamos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="inicio">Inicio</a></li>
                        <li class="breadcrumb-item active">Préstamos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

        <?php
        $sumaPendiente  = controladorPrestamo::ctrlSumarPendientes();
        $totalPendiente = number_format((float) ($sumaPendiente["totalPendiente"] ?? 0), 2);
        ?>

        <!-- Tarjeta resumen de dinero pendiente -->
        <div class="row">
            <div class="col-lg-4 col-12">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>$<?php echo $totalPendiente; ?></h3>
                        <p>Total Pendiente (Anotado)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Default box -->
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal">
                    <i class="fas fa-plus-square"></i> Nuevo Préstamo
                </button>
            </div>
            <div class="card-body">

                <!-- Modal Nuevo Préstamo -->
                <div class="modal fade" id="myModal" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="post">
                                <div class="modal-header">
                                    <h4 class="modal-title">Anotar Dinero Prestado</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>

                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="nuevaPersonaPrestamo" placeholder="¿A quién se prestó?" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="nuevaDescripcionPrestamo" placeholder="Detalle / nota (físico, cuenta, motivo)" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="number" step="0.01" min="0.01" class="form-control" name="nuevoMontoPrestamo" placeholder="Monto (0.00)" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="nuevaFechaPrestamo" value="<?php echo date('Y-m-d'); ?>" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Guardar Anotación</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                </div>

                                <?php
                                $objGuardar = new controladorPrestamo();
                                $objGuardar->ctrlGuardarPrestamo();
                                ?>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Editar Préstamo -->
                <div class="modal fade" id="myModalEditar" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="post">
                                <div class="modal-header">
                                    <h4 class="modal-title">Editar Préstamo</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>

                                <div class="modal-body">
                                    <input type="hidden" id="idPrestamoEditar" name="idPrestamoEditar">

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="editarPersonaPrestamo" name="editarPersonaPrestamo" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="editarDescripcionPrestamo" name="editarDescripcionPrestamo" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="number" step="0.01" min="0.01" class="form-control" id="editarMontoPrestamo" name="editarMontoPrestamo" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" id="editarFechaPrestamo" name="editarFechaPrestamo" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                </div>

                                <?php
                                $objEditar = new controladorPrestamo();
                                $objEditar->ctrlEditarPrestamo();
                                ?>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tabla de préstamos -->
                <table id="tablePrestamos" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>PERSONA</th>
                            <th>DESCRIPCIÓN</th>
                            <th>MONTO</th>
                            <th>FECHA PRÉSTAMO</th>
                            <th>FECHA PAGO</th>
                            <th>ESTADO</th>
                            <th>ACCIÓN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $listaPrestamos = controladorPrestamo::ctrlCargarPrestamos();
                        foreach ($listaPrestamos as $value) {
                            $yaPasoIngreso = ((int) ($value["pasado_a_ingreso"] ?? 0)) === 1;
                            $esFisico      = (($value["medio_pago"] ?? "") === "Fisico");
                        ?>
                            <tr>
                                <td><?php echo $value["id_prestamo"]; ?></td>
                                <td><?php echo htmlspecialchars($value["persona"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($value["descripcion"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>$<?php echo number_format((float) $value["monto"], 2); ?></td>
                                <td><?php echo htmlspecialchars($value["fecha_prestamo"], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo $value["fecha_pago"] ? htmlspecialchars($value["fecha_pago"], ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                <td>
                                    <?php if ($value["estado"] == "Pendiente") { ?>
                                        <span class="badge badge-warning">Pendiente</span>
                                    <?php } else { ?>
                                        <span class="badge badge-success">Pagado</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <!-- Editar -->
                                    <button type="button"
                                        class="btn btn-warning btn-sm editarPrestamoTabla"
                                        data-toggle="modal"
                                        data-target="#myModalEditar"
                                        id_prestamo="<?php echo $value["id_prestamo"]; ?>"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <?php if ($value["estado"] == "Pendiente") { ?>
                                        <!-- Marcar Pagado -->
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="idPrestamoPagar" value="<?php echo $value["id_prestamo"]; ?>">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Pagado
                                            </button>
                                        </form>

                                        <!-- Pagado en físico (no entra a ingresos/cuenta) -->
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="idPrestamoFisico" value="<?php echo $value["id_prestamo"]; ?>">
                                            <button type="submit" class="btn btn-dark btn-sm" title="Cobrado en efectivo/físico, no entra a ingresos">
                                                <i class="fas fa-money-bill-wave"></i> Pagado físico
                                            </button>
                                        </form>
                                    <?php } ?>

                                    <?php if (!$yaPasoIngreso && !$esFisico) { ?>
                                        <!-- Pasar a Ingresos -->
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="idPrestamoIngreso" value="<?php echo $value["id_prestamo"]; ?>">
                                            <button type="submit" class="btn btn-info btn-sm">
                                                <i class="fas fa-file-import"></i> Pasar a Ingresos
                                            </button>
                                        </form>
                                    <?php } elseif ($esFisico) { ?>
                                        <span class="badge badge-dark">Cobrado en físico</span>
                                    <?php } else { ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                                            <i class="fas fa-check-double"></i> En Ingresos
                                        </button>
                                    <?php } ?>

                                    <!-- Eliminar -->
                                    <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar esta anotación de préstamo?');">
                                        <input type="hidden" name="idPrestamoEliminar" value="<?php echo $value["id_prestamo"]; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <?php
                $objPagar = new controladorPrestamo();
                $objPagar->ctrlPagarPrestamo();

                $objFisico = new controladorPrestamo();
                $objFisico->ctrlPagarFisicoPrestamo();

                $objIngreso = new controladorPrestamo();
                $objIngreso->ctrlPasarAIngreso();

                $objEliminar = new controladorPrestamo();
                $objEliminar->ctrlEliminarPrestamo();
                ?>

            </div>
        </div>

    </section>
</div>