<?php
$datosFormulario = $_GET;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sorteo!</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="../css/main.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100">

  <main class="container flex-grow-1 py-5">
    <div class="row">
      <h1 class="m-2 text-light text-center">¡Ya estás participando, <?= $datosFormulario['nombre'] ?>!</h1>
      <h2 class="m-2 text-light">Por una camiseta firmada por los jugadores</h2>
      <p class="fw-bold h4 m-4 text-light">Tus datos:</p>

      <div class="col-12 col-md-6">
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><?= $datosFormulario['nombre'] ?></li>
          <hr>
          <li class="list-group-item"><?= $datosFormulario['email'] ?></li>
          <hr>
          <li class="list-group-item"><?= $datosFormulario['fecha'] ?></li>
        </ul>
      </div>

      <div class="col-12 col-md-6 d-flex justify-content-center">
        <div class="row">
          <div class="col-12">
            <p class="h3 fw-bold text-danger text-center mb-2 p-3">¡Gracias por participar!</p>
          </div>
          <div class="col-12">
            <img class="img-fluid d-block w-50 m-auto" src="../img/ropa/river-p-2023.png" alt="gracias por participar" />
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-3">
    <div class="container">
      © 2024 Da Vinci - Todos los Derechos Reservados
    </div>
  </footer>

</body>
</html>