<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    
    $stmt = $connection->prepare("SELECT COUNT(*) FROM orders_tbl WHERE status = 'delivered'");
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_row();
    echo json_encode(["status" => "success", "total_sales" => $row[0]]);
}

?>
