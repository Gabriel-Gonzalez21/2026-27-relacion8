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

$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

$sql = "SELECT * FROM usuarios";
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
        Nick: <input type="text" name="nick">
        Provincia: <input type="text" name="provincia">
        Borrado: <select name="borrado">
            <option value="">--</option>
            <option value="0">Activo</option>
            <option value="1">Borrado</option>
        </select>
        <input type="submit" value="Filtrar">
    </form>

    <a href="nuevoUsuario.php">Añadir nuevo usuario</a>

    <h1>Usuarios</h1>

    <table border="1">
        <tr>
            <th>Nick</th>
            <th>Nombre</th>
            <th>NIF</th>
            <th>Provincia</th>
        </tr>

        <?php foreach ($usuarios as $usuario) { ?>
            <tr>
                <td><?= $usuario["nick"] ?></td>
                <td><?= $usuario["nombre"] ?></td>
                <td><?= $usuario["nif"] ?></td>
                <td><?= $usuario["provincia"] ?></td>
                <td>
                <a href="verUsuario.php?cod=<?= $usuario['cod_usuario'] ?>">Ver</a>
                <?php if ($acceso->puedePermiso(3)): ?>
                    | <a href="modificarUsuario.php?cod=<?= $usuario['cod_usuario'] ?>">Modificar</a>
                    | <a href="borrarUsuario.php?nick=<?= urlencode($usuario['nick']) ?>">Borrar</a>
                <?php endif; ?>
            </td>
            </tr>
        <?php } ?>
    </table>
<?php
}
