  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm-6">
                      <h1>Administración de Ingresos</h1>
                  </div>
                  <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                          <li class="breadcrumb-item"><a href="inicio">Incio</a></li>
                          <li class="breadcrumb-item active">Ingresos</li>
                      </ol>
                  </div>
              </div>
          </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">

          <!-- Default box -->
          <div class="card">
              <div class="card-header">
                  <button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal"><i class="fas fa-plus-square"></i> Nuevo Ingreso</button>
              </div>
              <div class="card-body">
                  <!-- Modal para guardar datos -->
                  <div class="modal fade" id="myModal" role="dialog">
                      <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                              <div class="modal-header">
                                  <h4 class="modal-title">Crear Ingreso</h4>
                              </div>
                              <div class="modal-body">
                                  <form method="post">
                                      <div class="card-body">
                                          <div class="row">
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripcion del Ingreso" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="categoria" id="categoria" placeholder="Ingrese el categoria" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="row">
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="number" step="0.01" class="form-control" name="monto" id="monto" placeholder="Ingrese el monto" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="responsable" id="responsable" placeholder="Ingrese el responsable" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="date" class="form-control" name="fecha" id="fecha" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                              </div>
                              <div class="modal-footer">
                                  <button type="submit" class="btn btn-primary">Guardar</button>
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                              <?php
                                $objIngreso = new controladorIngreso();
                                $objIngreso->ctrlGuardarIngreso();
                                ?>
                              </form>
                          </div>
                      </div>
                  </div>

                  <!-- Modal para editar datos -->
                  <div class="modal fade" id="myModalEditar" role="dialog">
                      <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                              <div class="modal-header">
                                  <h4 class="modal-title">Editar Ingreso</h4>
                              </div>
                              <div class="modal-body">
                                  <form method="post">
                                      <div class="card-body">
                                          <div class="row">
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="editarDescripcion" id="editarDescripcion" placeholder="Ingrese los nombres" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="editarCategoria" id="editarCategoria" placeholder="Ingrese la categiria" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="row">
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="editarMonto" id="editarMonto" placeholder="Ingrese el monto" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="text" class="form-control" name="editarResponsable" id="editarResponsable" placeholder="Ingrese el responsable" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="col-lg-6">
                                                  <div class="input-group mb-3">
                                                      <input type="date" class="form-control" name="editarFecha" id="editarFecha" placeholder="Ingrese fecha" required>
                                                      <div class="input-group-append">
                                                          <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                              </div>
                              <input type="hidden" name="id_ingreso" id="id_ingreso">
                              <div class="modal-footer">
                                  <button type="submit" class="btn btn-primary">Editar</button>
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                              <?php
                                $objIngreso = new controladorIngreso();
                                $objIngreso->ctrlActualizarDatosIngreso();
                                ?>
                              </form>
                          </div>
                      </div>
                  </div>

                  <!-- Tabla para presentar los datos de usuario -->
                  <table id="tableIngresos" class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>ID</th>
                              <th>DESCRIPCION</th>
                              <th>CATEGORIA</th>
                              <th>MONTO</th>
                              <th>RESPONSABLE</th>
                              <th>FECHA</th>
                              <th>ACCIONES</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php
                            $objIngreso = new controladorIngreso();
                            $dataIngresos = $objIngreso->ctrlCargarDatosIngresos();   // sin filtros
                            foreach ($dataIngresos as $value) {
                            ?>
                              <tr>
                                  <td><?php echo $value["id_ingreso"]; ?></td>
                                  <td><?php echo $value["descripcion"]; ?></td>
                                  <td><?php echo $value["categoria"]; ?></td>
                                  <td><?php echo $value["monto"]; ?></td>
                                  <td><?php echo $value["responsable"]; ?></td>

                                  <td><?php echo $value["fecha"]; ?></td>
                                  <td>
                                      <div class="btn-group">
                                          <button class="btn btn-warning editarIngresoTabla"
                                              data-toggle="modal"
                                              data-target="#myModalEditar"
                                              id_ingreso="<?php echo $value["id_ingreso"]; ?>">
                                              <i class="fas fa-edit"></i>
                                          </button>
                                          <button class="btn btn-danger eliminarIngresoTabla"
                                              id_ingreso="<?php echo $value["id_ingreso"]; ?>">
                                              <i class="fas fa-trash-alt"></i>
                                          </button>
                                      </div>
                                  </td>
                              </tr>
                          <?php } ?>
                      </tbody>
                      <tfoot>
                          <tr>
                              <th>ID</th>
                              <th>DESCRIPCION</th>
                              <th>CATEGORIA</th>
                              <th>MONTO</th>
                              <th>RESPONSABLE</th>
                              <th>FECHA</th>
                              <th>ACCIONES</th>
                          </tr>
                      </tfoot>

                  </table>
              </div>
              <!-- /.card-body -->

          </div>
          <!-- /.card -->

      </section>
      <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->