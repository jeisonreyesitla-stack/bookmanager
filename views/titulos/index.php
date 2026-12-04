<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Titulo.php";

$database = new Database();
$db = $database->conectar();

$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

include __DIR__ . "/../../includes/header.php";
?>

<h2>Titulos</h2>
<a href="crear.php" class="btn btn-primary mb-3">Nuevo Titulo</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>Editorial</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($titulos as $titulo): ?>
        <tr>
            <td><?php echo $titulo['id_titulo']; ?></td>
            <td><?php echo $titulo['titulo']; ?></td>
            <td><?php echo $titulo['nombre_pub']; ?></td>
            <td><?php echo $titulo['precio']; ?></td>
            <td>
                <a href="editar.php?id=<?php echo $titulo['id_titulo']; ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?php echo $titulo['id_titulo']; ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
