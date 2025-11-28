<?php
$host = "sql313.infinityfree.com";
$user = "if0_40509140";
$pass = "Ubh5knK98ZCCC4i";
$db   = "if0_40509140_lscsd";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>