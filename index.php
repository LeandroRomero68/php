<?php

require_once "functions/autoload.php";


// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

$vista = Vista::validar_vista($_GET['sec'] ?? 'introduccion');
$indumentariaDisponibles = Indumentaria :: listado_completo();

// Autenticacion::verify($vista->getRestringida());


Autenticacion::verify($vista->getRestringida());
$userData = $_SESSION['loggedIn'] ?? FALSE;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tienda oficial river plate :: <?= $vista->getTitulo() ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <link rel="stylesheet" href="css/main.css">

    <script src="https://kit.fontawesome.com/749f5445a7.js" crossorigin="anonymous"></script>

</head>

<body class="bg-danger">

    <header class="container-fluid">
        <nav class="navbar sticky-top  navbar-expand-md bg-dark" data-bs-theme="dark">
            <div class="container">
                <div class="navbar-brand text-uppercase">Tienda River Plate</div>

                <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#barraNavegacion">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="barraNavegacion">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active text-uppercase" href="index.php?sec=introduccion">Introduccion</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active text-uppercase" href="index.php?sec=datos_personales">Alumno</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active text-uppercase" href="index.php?sec=titulares&titulares=principal">camisetas titulares</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active text-uppercase" href="index.php?sec=ofertas">Descuentos</a>
                        </li>

                        <div class="btn-group">
                        <li class="nav-item">
                        <a class="nav-link text-uppercase" href="index.php?sec=productos">Productos</a>
                        </li>
                        <button type="button" class="btn btn-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                            <ul class="dropdown-menu">

                            <?PHP foreach ($indumentariaDisponibles as $i) { ?>
                        <li class="nav-item text-uppercase">
                            <a class="nav-link" href="index.php?sec=catalogo&ind=<?= $i->getId() ?>"><?= $i->getNombre() ?></a>
                        </li>
                            <?PHP } ?>
                            
                                </li>
                            </ul>
                        </li>
                        </div>
                        <li class="nav-item">
                            <a class="nav-link text-uppercase" href="index.php?sec=formulario">Formulario</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-uppercase" href="index.php?sec=galeria">Galeria</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link bg-danger text-light rounded me-2" href="index.php?sec=carrito">Carrito<i class="fa-solid fa-cart-shopping"></i></a>
                        </li>

                         <?PHP if ($userData) { ?>
                        <li class="nav-item">
                            <a class="nav-link bg-danger text-light rounded me-2" href="index.php?sec=panel_usuario"><?= $userData['nombre_completo'] ?? "" ?> </a>
                        </li>
                    <?PHP } ?>

                    <li class="nav-item <?= $userData ? "d-none" : "" ?>">
                        <a class="nav-link fw-bold" href="index.php?sec=login">Iniciar Sesión</a>
                    </li>

                    <li class="nav-item <?= $userData ? "" : "d-none" ?>">
                        <a class="nav-link fw-bold" href="admin/actions/auth_logout.php">Cerrar Sesión<span class="fw-light"></span></a>
                    </li>
                    </ul>
                </div>
            </div>
        </nav>

    </header>

   <main class="container">
        <?PHP
        require_once "views/{$vista->getNombre()}.php";
        ?>
    </main>

    <footer class="container-fluid d-flex flex-column align-items-center pt-3 p-0 text-white bg-dark">

        <div class="container mt-md-2 mb-md-5 d-md-flex flex-md-row-reverse justify-content-md-evenly align-items-md-center">
            <img class="d-block m-auto m-md-0 rounded-circle" src="img/escudo_r.png" alt="imagen del autor">
            <div>
                <!-- <h1 class="my-3 text-center">Sobre mi</h1> -->
                <ul class="mb-3 p-0 list-unstyled text-center">
                    <li>Leandro Lionel Romero DAlegre</li>
                    <li>31/07/1989</li>
                    <li>35 años</li>
                    <li><a class="text-light" href="mailto:leandro.romerod@davinci.edu.ar">leandro.romerod@davinci.edu.ar</a></li>
                </ul>
            </div>
        </div>

        <div class="container-fluid text-center bg-danger">
            <a class="link-underline link-underline-opacity-0 text-white" href="#">© 2024 Da Vinci - Todos los Derechos Reservados.<i class="mx-3 fa-solid fa-arrow-up"></i></a>
        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>