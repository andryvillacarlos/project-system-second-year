<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $name = $_GET['name'] ?? null;

    if (!$name) {
        echo json_encode(["error" => "User name is required"]);
        exit;
    }

    try {
        $stmt = $connection->prepare("SELECT cart_id, product_name, quantity, price, product_image FROM cart_tbl WHERE customer_name = ?");
        $stmt->bind_param("s", $name);
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $cartItems = [];

            while ($row = $result->fetch_assoc()) {
                $cartItems[] = $row;
            }

            echo json_encode(["cart" => $cartItems]);
        } else {
            throw new Exception("Failed to fetch cart data");
        }

        $stmt->close();
        $connection->close();
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
}
?>
