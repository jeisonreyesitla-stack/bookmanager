<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->conectar();
$tiendaModel = new Tienda($db);

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_tienda = trim($_POST["nombre_tienda"]);
    $ciudad = trim($_POST["ciudad"]);

    if ($nombre_tienda == "" || $ciudad == "") {
        $error = "El nombre y la ciudad son obligatorios";
    } else {
        $tiendaModel->create($_POST);
        header("Location: index.php");
        exit;
    }
}

include __DIR__ . "/../../includes/header.php";
?>

<h2>Nueva Tienda</h2>

<?php if ($error != ""): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Nombre de la tienda</label>
        <input type="text" name="nombre_tienda" class="form-control" value="<?php echo isset($_POST['nombre_tienda']) ? $_POST['nombre_tienda'] : ''; ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control" value="<?php echo isset($_POST['ciudad']) ? $_POST['ciudad'] : ''; ?>">
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
