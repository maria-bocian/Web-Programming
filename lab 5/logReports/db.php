<?php
$host = "localhost";
$user = "root";
$password = "";        
$database = "logreports";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Conexiune esuata: " . mysqli_connect_error());
}
?>