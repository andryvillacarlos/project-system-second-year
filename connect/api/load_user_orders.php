<?php
include('../connect.php');

             
error_reporting(E_ALL);  
ini_set('display_errors', 1);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    
    if (!isset($_GET['customer_name'])) {
        echo json_encode(["status" => "Failed", "message" => "No customer name provided"]);
        exit;
    }

    $customer_name = $_GET['customer_name'];

   
    if ($connection->connect_error) {
        echo json_encode(["status" => "Failed", "message" => "Database connection failed: " . $connection->connect_error]);
        exit;
    }

    $stmt = $connection->prepare("SELECT * FROM orders_tbl WHERE customer_name = ?");
    if (!$stmt) {
        echo json_encode(["status" => "Failed", "message" => "SQL statement preparation failed"]);
        exit;
    }

    $stmt->bind_param("s", $customer_name);
    $stmt->execute();


    $result = $stmt->get_result();
    $orders = [];

    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    if (count($orders) > 0) {
        echo json_encode(["status" => "Success", "orders" => $orders]);
    } else {
        echo json_encode(["status" => "Failed", "message" => "No orders found for this customer"]);
    }
}
?>
