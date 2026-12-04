<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->conectar();
$tiendaModel = new Tienda($db);

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tiendaModel->delete($id);
    header("Location: index.php");
    exit;
}

$tienda = $tiendaModel->getById($id);

include __DIR__ . "/../../includes/header.php";
?>

<h2>Eliminar Tienda</h2>

<p>Estas seguro que deseas eliminar la tienda <strong><?php echo $tienda['nombre_tienda']; ?></strong>?</p>

<form method="POST">
    <button type="submit" class="btn btn-danger">Si, eliminar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
