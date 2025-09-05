<?php
$server = "localhost";
$user   = "root";
$pwd    = "";
$db     = "dbrrhh";

$conn = new mysqli($server, $user, $pwd, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

/* alias para código viejo que usa $con */
$con = $conn;
