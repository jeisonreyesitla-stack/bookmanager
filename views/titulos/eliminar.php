<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Titulo.php";

$database = new Database();
$db = $database->conectar();
$tituloModel = new Titulo($db);

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tituloModel->delete($id);
    header("Location: index.php");
    exit;
}

$tituloActual = $tituloModel->getById($id);

include __DIR__ . "/../../includes/header.php";
?>

<h2>Eliminar Titulo</h2>

<p>Estas seguro que deseas eliminar el titulo <strong><?php echo $tituloActual['titulo']; ?></strong>?</p>

<form method="POST">
    <button type="submit" class="btn btn-danger">Si, eliminar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
