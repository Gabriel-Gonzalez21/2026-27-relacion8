<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK"  => "/index.php"
    ],
    [
        "TEXTO" => "inicio",
        "LINK"  => ""
    ]
];



$errores = [];

//Al pulsar en guardar
if(isset($_POST["login"])){
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    if ($usuario == ""){
        $errores["usuario"] = "El campo usuario no puede estar vacío";
    }

    if ($password == ""){
        $errores["password"] = "El campo contraseña no puede estar vacío";
    }


    //validacion de usuario
    if (count($errores) == 0) {

        if (!$acl->esValido($usuario, $password)) {

            $errores["login"] = "Usuario o contraseña incorrectos";

        }else {

            $codUsuario = $acl->getCodUsuario($usuario);

            $acceso->registrarUsuario($usuario, $acl->getNombre($codUsuario), $acl->getPermisos($codUsuario));

            header("Location: /index.php");
            exit;
        }
    }

}


//dibuja la plantilla de la vista
inicioCabecera("Relación 8: Sesiones, seguridad");
cabecera();
finCabecera();
inicioCuerpo("Relación 8: Sesiones, seguridad");
cuerpo($errores);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera(){

}


//vista
function cuerpo($errores)
{
?>
    
    <h1>Login</h1>

    <!--Error general-->
    <?php
        if (isset($errores["login"])) {
            echo $errores["login"];
        }
    ?>

    <form action="" method="post">
        <label for="">Usuario:</label>
        <input type="text" name="usuario">
            <?php 
            if (isset($errores["usuario"])) {
                echo $errores["usuario"];
            }
            ?>

        <br>
        <br>

        <label for="">Contraseña:</label>
        <input type="password" name="password">
            <?php 
            if (isset($errores["password"])) {
                echo $errores["password"];
            }
            ?>
        <br>
        <br>

        <button type="submit" name="login">Loguearse</button>
    </form>



<?php
}
