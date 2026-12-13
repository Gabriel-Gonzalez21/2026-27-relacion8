<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once(dirname(__FILE__) . "/../config/acceso_bd.php");

//acceso solo permisos 2 o 3
if (!$acceso->puedePermiso(2) && !$acceso->puedePermiso(3)) {
    paginaError("Acceso no permitido"); exit;
}

// Conexión
$bd = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);
if ($bd->connect_errno) {
    die("Error de conexión: " . $bd->connect_error);
}
$bd->set_charset("utf8");

$mensaje = "";
$nick = $nombre = $provincia = $nif = $direccion = $poblacion = $cp = $fecha_nacimiento = "";
$borrado = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nick            = trim($_POST["nick"] ?? "");
    $nif             = trim($_POST["nif"] ?? "");
    $nombre          = trim($_POST["nombre"] ?? "");
    $direccion       = trim($_POST["direccion"] ?? "");
    $poblacion       = trim($_POST["poblacion"] ?? "");
    $provincia       = trim($_POST["provincia"] ?? "");
    $cp              = trim($_POST["cp"] ?? "00000");
    $fecha_nacimiento= trim($_POST["fecha_nacimiento"] ?? null);
    $borrado         = isset($_POST["borrado"]) ? 1 : 0;

    // Gestión de foto
    $fotoNombre = "default.png"; // foto por defecto
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $fotoNombre = bin2hex(random_bytes(10)) . "." . $ext; 
        $destino = dirname(__FILE__) . "/../../imagenes/fotos/" . $fotoNombre;
        move_uploaded_file($_FILES["foto"]["tmp_name"], $destino);
    }

    if ($nick === "" || $nombre === "" || $provincia === "") {
        $mensaje = "Nick, nombre y provincia son obligatorios.";
    } else {
        $stmt = $bd->prepare("INSERT INTO usuarios 
            (nick, nombre, nif, direccion, poblacion, provincia, CP, fecha_nacimiento, borrado, foto) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssds", 
            $nick, $nombre, $nif, $direccion, $poblacion, $provincia, $cp, $fecha_nacimiento, $borrado, $fotoNombre
        );
        if ($stmt->execute()) {
            $nuevoCod = $stmt->insert_id;
            header("Location: verUsuario.php?cod=" . $nuevoCod);
            exit;
        } else {
            $mensaje = "Error al insertar: " . $bd->error;
        }
        $stmt->close();
    }
}

// Plantilla
inicioCabecera("Nuevo usuario");
finCabecera();
inicioCuerpo("Añadir usuario");
cuerpo($mensaje, $nick, $nif, $nombre, $direccion, $poblacion, $provincia, $cp, $fecha_nacimiento, $borrado);
finCuerpo();

$bd->close();

//-----------------Vista--------------------------------------
function cuerpo(string $mensaje, string $nick, string $nif, string $nombre, string $direccion, string $poblacion, string $provincia, string $cp, string $fecha_nacimiento, int $borrado) {
?>
<?php if ($mensaje): ?>
    <p style="color:red;"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label>Nick:</label>
    <input type="text" name="nick" value="<?= htmlspecialchars($nick) ?>" required><br><br>

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required><br><br>

    <label>NIF:</label>
    <input type="text" name="nif" value="<?= htmlspecialchars($nif) ?>"><br><br>

    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?= htmlspecialchars($direccion) ?>"><br><br>

    <label>Población:</label>
    <input type="text" name="poblacion" value="<?= htmlspecialchars($poblacion) ?>"><br><br>

    <label>Provincia:</label>
    <input type="text" name="provincia" value="<?= htmlspecialchars($provincia) ?>" required><br><br>

    <label>Código Postal:</label>
    <input type="text" name="cp" value="<?= htmlspecialchars($cp) ?>"><br><br>

    <label>Fecha de nacimiento:</label>
    <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($fecha_nacimiento) ?>"><br><br>

    <label>Borrado:</label>
    <input type="checkbox" name="borrado" value="1" <?= $borrado ? "checked" : "" ?>><br><br>

    <label>Foto:</label>
    <input type="file" name="foto" accept="image/*"><br><br>

    <input type="submit" value="Guardar">
    <a href="index.php">Cancelar</a>
</form>
<?php
}