<?PHP

require_once "../functions/autoload.php";

$vista = Vista::validar_vista($_GET['sec'] ?? 'dashboard');


Autenticacion::verify($vista->getRestringida());
$userData = $_SESSION['loggedIn'] ?? FALSE;

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Tienda de River Plate :: <?= $vista->getTitulo() ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <link href="../css/styles.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light text-uppercase bg-danger text-white">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Panel de Administración</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">

                     <?PHP if ($userData) { ?>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?sec=dashboard">Inicio</a>
                    </li>                
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?sec=admin_tienda">Tienda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?sec=admin_indumentaria">Indumentaria</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?sec=admin_talles">Talles</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-dark me-2" href="../index.php">Volver a la Tienda</a>
                    </li>
                    <li class="nav-item">
                            <a class="nav-link bg-danger text-light rounded me-2" href="index.php?sec=panel_usuario">🙍‍♂️​ <?= $userData['nombre_completo'] ?? "" ?> </a>
                        </li>
                    <?PHP } ?>

                    <li class="nav-item <?= $userData ? "d-none" : "" ?>">
                        <a class="nav-link fw-bold" href="index.php?sec=login">Iniciar Session</a>
                    </li>

                    <li class="nav-item <?= $userData ? "" : "d-none" ?>">
                        <a class="nav-link fw-bold" href="actions/auth_logout.php">Cerrar Session <span class="fw-light"></span></a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <?PHP
            require_once "views/{$vista->getNombre()}.php";
        ?>
    </main>

    <footer class="container-fluid d-flex flex-column align-items-center pt-3 p-0 text-white bg-dark">

        <div class="container mt-md-2 mb-md-5 d-md-flex flex-md-row-reverse justify-content-md-evenly align-items-md-center">
            <div>
                <ul class="mb-3 p-0 list-unstyled text-center">
                    <li>Leandro Lionel Romero DAlegre</li>
                    <li>31/07/1989</li>
                    <li>35 años</li>
                    <li>
                        <a class="text-light" href="mailto:leandro.romerod@davinci.edu.ar">
                            leandro.romerod@davinci.edu.ar
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="container-fluid text-center bg-danger py-2">
            <a class="link-underline link-underline-opacity-0 text-white" href="#">
                © 2024 Da Vinci - Todos los Derechos Reservados.
                <i class="mx-3 fa-solid fa-arrow-up"></i>
            </a>
        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js" integrity="sha384-qKXV1j0HvMUeCBQ+QVp7JcfGl760yU08IQ+GpUo5hlbpg51QRiuqHAJz8+BrxE/N" crossorigin="anonymous"></script>

</body>
</html>