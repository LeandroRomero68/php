<div class="row my-5">
    <div class="col">
        <h1 class="text-center mb-5 fw-bold">Agregar una nueva indumentaria</h1>


        <form class="row g-3" action="actions/add_indumentaria_acc.php" method="POST" enctype="multipart/form-data">

            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="descripcion" class="form-label">Descripcion</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="img" class="form-label">Imagen</label>
                <input class="form-control" type="file" id="img" name="img" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Cargar</button>

        </form>

    </div>

</div>