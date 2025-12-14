
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularios</title>
</head>
<body>
    <div class="container pt-5 flex-grow-1 min-vh-100 d-flex flex-column justify-content-start">
    <h1 class="text-center text-light text-uppercase mb-5">Sorteo!</h1>

    <form action="datos_formulario/datos_form.php" method="get">

        <div class="form-floating mb-4"> 
            <input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre" required>
            <label class="form-label" for="nombre">Ingrese su Nombre</label>
        </div>

        <div class="form-floating mb-4"> 
            <input class="form-control" type="email" name="email" id="email" placeholder="Ingrese su email" required>
            <label class="form-label" for="email">Ingrese su Email</label>
        </div>

        <div class="form-floating mb-4"> 
            <input class="form-control" type="date" name="fecha" id="fecha" placeholder="Fecha de Nacimiento" required>
            <label class="form-label" for="fecha">Fecha de Nacimiento</label>
        </div>

        <input type="submit" class="btn btn-danger w-50 text-light mb-4 d-block mx-auto hoververmas" value="Enviar">

    </form>
</div>