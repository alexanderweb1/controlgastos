<div class="register-box">
    <div class="card card-outline card-success">
        <div class="card-header text-center">
            <a href="inicio" class="h1"><b>Control</b> de Gastos</a>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Registrar nuevo usuario</p>

            <form method="post">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="crearNombres" placeholder="Ingrese los nombres" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="crearApellidos" placeholder="Ingrese los apellidos" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="crearUsuario" placeholder="Ingrese el nombre de usuario" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-id-badge"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="crearContrasenia" placeholder="Ingrese la contraseña" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-success btn-block">Registrar</button>
                    </div>
                </div>

                <?php
                $objUsuario = new contraladorUsuario();
                $objUsuario->ctrlGuardarUsuario("inicio");
                ?>
            </form>

            <p class="mt-3 mb-0 text-center">
                <a href="inicio" class="text-center">Ya tengo cuenta</a>
            </p>
        </div>
    </div>
</div>