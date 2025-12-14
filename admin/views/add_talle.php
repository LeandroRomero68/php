<form class="mx-auto bg-whitesmoke p-5 rounded-4 col-12 col-md-9 col-lg-6" 
      action="actions/add_talle_acc.php" 
      method="POST" 
      enctype="multipart/form-data">

    <div class="row mb-3">
        <label for="nombre" class="col-6 form-label fw-bold">Tipo de talle</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>

    <div class="row mb-3">
        <label for="img" class="col-6 form-label fw-bold">Imagen del talle</label>
        <input type="file" class="form-control" id="img" name="img" accept="image/*">
    </div>

    <div class="d-flex flex-column-reverse justify-content-center mt-5 flex-lg-row mx-auto gap">
        <button type="reset" class="btn btn-outline-secondary w-btn">Restablecer</button>
        <button type="submit" class="btn btn-primary w-btn">Enviar</button>
    </div>
</form>