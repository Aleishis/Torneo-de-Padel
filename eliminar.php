<?php 

echo "<h1>saludos desde empalme el ombligo del universo </h1>";

include_once("modulos/db.php");

$id = $_GET["id"];

$resultado = $con->query("DELETE FROM jugadores WHERE id = $id");

if($resultado) { //resultado retorna la cantidad de rows afectadas, todo diferente de 0 es True
    header("location:index.php?eliminado=$id"); //header es para redireccionar
}else{
    echo "El jugador $id no se pudo eliminar"; 
}



/*url esta compuesta de tres partes:

1.- Dominio: http://pagina.com -- http://localhost

2.- archivo: carpeta/nombreArchivo.php

3.- parametros: ?nombre=valor & nombre2=valor2

http://localhost/torneos/eliminar.php?id=1
*/


/*Los parametros quedan guardados en un array con _GET 

$id = $_GET["id"];
echo "voy a eliminar al usuario $id";
*/



?>