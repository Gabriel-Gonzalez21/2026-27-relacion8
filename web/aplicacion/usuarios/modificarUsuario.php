<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/aplicacion/config/acceso_bd.php");

// CONTROLADOR

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Modificar usuario", "LINK" => ""]
];


if (!$acceso->hayUsuario() || !$acceso->puedePermiso(2) /*|| !$acceso->puedePermiso(3)*/) {
    paginaError("No tiene permisos");
    exit;
}

$cod = $_GET["cod"] ?? 0;

$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);


//Buscar usuario
$sql = "SELECT * FROM usuarios WHERE cod_usuario = $cod";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    paginaError("Usuario no encontrado");
    exit;
}

$usuario = $resultado->fetch_assoc();
$errores = [];


//Si se envía el formulario
if (isset($_POST["guardar"])) {
    $nombre = trim($_POST["nombre"]);
    $nif = trim($_POST["nif"]);
    $direccion = trim($_POST["direccion"]);
    $poblacion = trim($_POST["poblacion"]);
    $provincia = trim($_POST["provincia"]);
    $cp = trim($_POST["cp"]);
    $fecha_nacimiento = trim($_POST["fecha_nacimiento"]);

    //Validaciones
    if ($nombre == "") {
        $errores["nombre"] = "Debe indicar un nombre";
    }

    if ($cp != "" && mb_strlen($cp) != 5) {
        $errores["cp"] = "CP incorrecto";
    }

    if (count($errores) == 0) {
        $fechaSql = $fecha_nacimiento === ""
            ? "NULL"
            : "'" . $conexion->real_escape_string($fecha_nacimiento) . "'";
        $sql = "UPDATE usuarios SET 
                    nombre = '$nombre', 
                    nif = '$nif', 
                    direccion = '$direccion', 
                    poblacion = '$poblacion', 
                    provincia = '$provincia', 
                    cp = '$cp', 
                    fecha_nacimiento = $fechaSql 
                WHERE cod_usuario = $cod";

        $conexion->query($sql);

        header("Location: verUsuario.php?cod=" . $cod);
        exit;
    }

    //Mantener valores introducidos
    $usuario["nombre"] = $nombre;
    $usuario["nif"] = $nif;
    $usuario["direccion"] = $direccion;
    $usuario["poblacion"] = $poblacion;
    $usuario["provincia"] = $provincia;
    $usuario["cp"] = $cp;
    $usuario["fecha_nacimiento"] = $fecha_nacimiento;
}


// PLANTILLA
inicioCabecera("Modificar usuario");
cabecera();
finCabecera();

inicioCuerpo("Modificar usuario", $barraUbi);
cuerpo($usuario, $errores);
finCuerpo();

// **********************************************************

function cabecera()
{
}

function cuerpo(array $usuario, array $errores)
{
?>
    <h1>Modificar usuario</h1>

    <form method="post">
        Nick:
        <input type="text" value="<?= $usuario["nick"] ?>" readonly>
        <br><br>

        Nombre:
        <input type="text" name="nombre" value="<?= $usuario["nombre"] ?>">
        <br>
        <?= $errores["nombre"] ?? "" ?>
        <br><br>

        NIF:
        <input type="text" name="nif" value="<?= $usuario["nif"] ?>">
        <br><br>

        Dirección:
        <input type="text" name="direccion" value="<?= $usuario["direccion"] ?>">
        <br><br>

        Población:
        <input type="text" name="poblacion" value="<?= $usuario["poblacion"] ?>">
        <br><br>

        Provincia:
        <input type="text" name="provincia" value="<?= $usuario["provincia"] ?>">
        <br><br>

        CP:
        <input type="text" name="cp" value="<?= $usuario["cp"] ?>">
        <br>
        <?= $errores["cp"] ?? "" ?>
        <br><br>

        Fecha nacimiento:
        <input type="date" name="fecha_nacimiento" value="<?= $usuario["fecha_nacimiento"] ?>">
        <br><br>

        <button type="submit" name="guardar">Guardar cambios</button>
    </form>

    <br>

    <a href="index.php">Cancelar</a>
    |
    <a href="verUsuario.php?cod=<?= $usuario["cod_usuario"] ?>">Volver al usuario</a>
<?php
}
