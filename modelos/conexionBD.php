<?php
$host = "yamabiko.proxy.rlwy.net";
$_puerto = "19280";
$user = "root";
$pass = "DJKaZrFYvmqQnBJDXhWEmnpIbdSfobPC";
$bd = "railway";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$bd", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexion: " . $e->getMessage();
}
