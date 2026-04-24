<?php

// Configuration file

session_start();

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';       
$db_name = 'recipes_list';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection to the database failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
