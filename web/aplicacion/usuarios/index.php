<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/aplicacion/config/acceso_bd.php");

// CONTROLADOR

if (!$acceso->hayUsuario() || !$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos para acceder");
    exit;
}

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => ""]
];



$usuarios = [];


//Recoger los filtros
$nick = $_GET["nick"] ?? "";
$provincia = $_GET["provincia"] ?? "";
$borrado = $_GET["borrado"] ?? "";
$orden = $_GET["orden"] ?? "nick";

$sql = "SELECT * FROM usuarios WHERE 1=1";

if ($nick != ""){
    $sql .= " AND nick LIKE '%$nick%'";
}

if ($provincia != ""){
    $sql .= " AND provincia LIKE '%$provincia%'";
}

if ($borrado != ""){
    $sql .= " AND borrado = $borrado";
}

$sql .= " ORDER BY $orden";


$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

$resultado = $conexion->query($sql);

while ($fila = $resultado->fetch_assoc()) {
    $usuarios[] = $fila;
}

// dibuja la plantilla
inicioCabecera("Usuarios");
cabecera();
finCabecera();

inicioCuerpo("Usuarios", $barraUbi);
cuerpo($usuarios, $acceso);
finCuerpo();

//**********************************************************
// VISTA

function cabecera()
{
}

function cuerpo(array $usuarios, $acceso)
{
?>
    <form method="get">
        Nick: <input type="text" name="nick" value="<?= $_GET["nick"] ?? "" ?>"> <!--Para que no se pierda el valor al filtrar-->
        Provincia: <input type="text" name="provincia" value="<?= $_GET["provincia"] ?? "" ?>"> 
        Borrado: <select name="borrado">
            <option value="">--</option>
            <option value="0">Activo</option>
            <option value="1">Borrado</option>
        </select>

        <label for="">Ordenar por:</label>
        <select name="orden">
            <option value="nick">Nick</option>
            <option value="nombre">Nombre</option>
            <option value="provincia">Provincia</option>
            <option value="fecha_nacimiento">Fecha nacimiento</option>
        </select>

        <input type="submit" value="Filtrar">
    </form>

    <?php if($acceso->puedePermiso(2)): ?>
        <a href="nuevoUsuario.php">Añadir nuevo usuario</a>
    <?php endif; ?>

    <h1>Usuarios</h1>

    <table border="1">
        <tr>
            <th>Nick</th>
            <th>Nombre</th>
            <th>NIF</th>
            <th>Provincia</th>
            <th>Poblacion</th>
        </tr>

        <?php foreach ($usuarios as $usuario) { ?>
            <tr>
                <td><?= $usuario["nick"] ?></td>
                <td><?= $usuario["nombre"] ?></td>
                <td><?= $usuario["nif"] ?></td>
                <td><?= $usuario["provincia"] ?></td>
                <td><?= $usuario["poblacion"] ?></td>
                <td>
                <a href="verUsuario.php?cod=<?= $usuario['cod_usuario'] ?>">Ver</a>
                <?php if ($acceso->puedePermiso(2)): ?> <!--CAMBIAR ESTO A PERMSISO 3-->
                    | <a href="modificarUsuario.php?cod=<?= $usuario['cod_usuario'] ?>">Modificar</a>
                    | <a href="borrarUsuario.php?cod=<?= $usuario['cod_usuario'] ?>">Borrar</a>
                      <!--<a href="nuevoUsuario.php">Añadir nuevo usuario</a>-->
                <?php endif; ?>
            </td>
            </tr>
        <?php } ?>
    </table>
<?php
}
