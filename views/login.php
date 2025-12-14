<div class="container pt-5 flex-grow-1 min-vh-100 d-flex flex-column justify-content-start">
    <div class="row my-5 justify-content-center">
        <div class="col col-md-5">

            <h1 class="text-center mb-5 fw-bold text-white text-uppercase">Iniciar Sesión</h1>

            <div>
                <?= Alerta::get_alertas(); ?>
            </div>

            <form class="row g-3" action="admin/actions/auth.login.php" method="POST">
                <div class="col-12 mb-3 text-white">
                    <label for="username" class="form-label">Nombre de Usuario</label>
                    <input type="text" class="form-control" id="username" name="username">
                </div>

                <div class="col-12 mb-3 text-white">
                    <label for="pass" class="form-label">Password</label>
                    <input type="password" class="form-control" id="pass" name="pass">
                </div>

                <button type="submit" class="btn btn-danger">Login</button>
            </form>

        </div>
    </div>
</div>