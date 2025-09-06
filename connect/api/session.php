<?php
session_start();
header("Content-Type: application/json");

if (isset($_SESSION['name'])) {
    echo json_encode([
        "status" => "Success",
        "name" => $_SESSION['name']
    ]);
} else {
    echo json_encode(["status" => "Error", "message" => "No session found"]);
}
?>
