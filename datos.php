<?php 

// Source - https://stackoverflow.com/a/21429652
// Posted by Fancy John, modified by community. See post 'Timeline' for change history
// Retrieved 2026-07-21, License - CC BY-SA 4.0
/*
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
*/

// codigo para mostrar los errores en vez de HTTP 500 etc.



include("conexionBD.php");
// incluye el archivo de conexionBD, que nos ayuda a realizar 
// la query con la variable conexion de conexionBD.

$nombre = $_POST["nombre"];
$email = $_POST["email"];
// se obtiene el valor del array de POST
// query para ingresar los datos del POST
$sql = "INSERT INTO Usuario (nombre,email)
          VALUES ('$nombre','$email')";

// Verificar si se registraron los datos en la BD la funcion
// devuelve true o false si realiza el query 
$fueInsertado = mysqli_query($conexion, $sql);

if($fueInsertado){
    echo "Usuario registrado!";
    }else{
        echo "Usuario no registrado";
    }
// cerramos la conexion
 mysqli_close($conexion);

?>