<?php
$connection = new mysqli("localhost","admin","1234","inventario");

if ($connection->connect_error) {
    die("Error conexión");
}
?>
