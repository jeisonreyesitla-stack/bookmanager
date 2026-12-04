<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->conectar();

$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

include __DIR__ . "/../../includes/header.php";
?>

<h2>Tiendas</h2>
<a href="crear.php" class="btn btn-primary mb-3">Nueva Tienda</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Ciudad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tiendas as $tienda): ?>
        <tr>
            <td><?php echo $tienda['id_tienda']; ?></td>
            <td><?php echo $tienda['nombre_tienda']; ?></td>
            <td><?php echo $tienda['ciudad']; ?></td>
            <td>
                <a href="editar.php?id=<?php echo $tienda['id_tienda']; ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?php echo $tienda['id_tienda']; ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
