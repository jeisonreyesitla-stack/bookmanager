<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Titulo.php";

$database = new Database();
$db = $database->conectar();
$tituloModel = new Titulo($db);

$id = $_GET["id"];
$publicadores = $tituloModel->getPublicadores();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST["titulo"]);
    $precio = $_POST["precio"];

    if ($titulo == "" || $precio < 0) {
        $error = "El titulo no puede estar vacio y el precio no puede ser negativo";
    } else {
        $tituloModel->update($id, $_POST);
        header("Location: index.php");
        exit;
    }
}

$tituloActual = $tituloModel->getById($id);

include __DIR__ . "/../../includes/header.php";
?>

<h2>Editar Titulo</h2>

<?php if ($error != ""): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Titulo</label>
        <input type="text" name="titulo" class="form-control" value="<?php echo $tituloActual['titulo']; ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Editorial</label>
        <select name="id_pub" class="form-select">
            <?php foreach ($publicadores as $pub): ?>
            <option value="<?php echo $pub['id_pub']; ?>" <?php echo ($pub['id_pub'] == $tituloActual['id_pub']) ? 'selected' : ''; ?>><?php echo $pub['nombre_pub']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $tituloActual['precio']; ?>">
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
