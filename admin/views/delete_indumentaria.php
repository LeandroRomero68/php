<?PHP
$id = $_GET['id'] ?? FALSE;
$indumentaria = Indumentaria::get_x_id($id);
?>

<div class="row my-5 g-3">
	<h1 class="text-center mb-5 fw-bold">¿Está seguro que desea eliminar esta indumentaria?</h1>
	<div class="col-12 col-md-6">
		<img src="../img/indumentaria/<?= $indumentaria->getImg() ?>" alt="Imágen Illustrativa de <?= $indumentaria->getNombre() ?>" class="img-fluid rounded shadow-sm d-block mx-auto mb-3">
	</div>

	<div class="col-12 col-md-6">


		<h2 class="fs-6">Nombre</h2>
		<p><?= $indumentaria->getNombre() ?></p>

		<h2 class="fs-6">Descripcion</h2>
		<p><?= $indumentaria->getDescripcion() ?></p>
		
		<a href="actions/delete_indumentaria_acc.php?id=<?= $indumentaria->getId() ?>" role="button" class="d-block btn btn-sm btn-danger mt-4">Eliminar</a>
	</div>
</div>