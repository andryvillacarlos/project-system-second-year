<?php
$localhost = "localhost";
$username = "root";
$password = "";
$db = "halo_db";

$connection = new mysqli($localhost, $username, $password, $db);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
