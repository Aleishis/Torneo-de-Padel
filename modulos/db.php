<?php
$host = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "padel";


$con = new mysqli($host, $usuario, $password, $baseDatos);

if ($con->connect_error){
    die("ERROR DE CONEXION: ").$con->connect_error;
} else{
    echo "Conexion exitosa <br>";
}
    