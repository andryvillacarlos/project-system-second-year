<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);


    file_put_contents("debug_log.txt", print_r($data, true));


    $product_id = intval($data["productId"]);
    $product_name = $data["productName"] ?? 'Unknown Product';
    $customer_name = $data["userName"] ?? 'Guest';
    $quantity = intval($data["selectedQuantity"]);
    $product_price = isset($data["productPrice"]) ? floatval(preg_replace('/[^\d.]/', '', $data["productPrice"])) : 0;
    $product_image = $data["productImage"] ?? '';


    $stmt = $connection->prepare("INSERT INTO cart_tbl (product_id, product_name, customer_name, quantity, price, product_image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issids", $product_id, $product_name, $customer_name, $quantity, $product_price, $product_image);


    if ($stmt->execute()) {
        echo json_encode(["status" => "Success"]);
    } else {
        echo json_encode(["status" => "Failed", "error" => $stmt->error]);
    }

    $stmt->close();
    $connection->close();
}
?>
