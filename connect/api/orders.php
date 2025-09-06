<?php 
include "../connect.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

error_reporting(E_ALL);
ini_set('display_errors', 1);


if ($_SERVER['REQUEST_METHOD'] == "POST") {


    $data = json_decode(file_get_contents("php://input"), true);
   
    if (!$data || !isset($data["name"]) || !isset($data["products"]) || !isset($data["grandTotal"]) || !isset($data["totalItems"]) || !isset($data["address"]) || !isset($data["date"])) {
        echo json_encode(["error" => "Invalid JSON input or missing fields", "received" => $data]);
        exit;
    }


    $userName = $data["name"];
    $totalPrice = floatval($data["grandTotal"]);
    $totalItems = intval($data["totalItems"]);
    $address = $data["address"];
    $products = $data["products"]; 
    $date = $data["date"];
    $deliveryDate = $data["deliveryDate"] ?? null; 
    $productsJson = json_encode($products);
    $status = 'pending'; 


    $connection->begin_transaction();

    try {
        $stmt = $connection->prepare("
        INSERT INTO orders_tbl (customer_name, total_price, total_items, address, order_date, products, status,delivery_date) 
        VALUES (?, ?, ?, ?, NOW(), ?, ?,?)
    ");
    
    $stmt->bind_param("sdissss", $userName, $totalPrice, $totalItems, $address, $productsJson, $status,$deliveryDate);
    
        if (!$stmt->execute()) {
            throw new Exception("Error inserting order: " . $stmt->error);
        }

   
        $orderId = $stmt->insert_id;
        $stmt->close();

      
        $connection->commit();
        
      
        echo json_encode(["success" => true, "message" => "Order placed successfully", "order_id" => $orderId]);

    } catch (Exception $e) {
       
        $connection->rollback();
        echo json_encode(["error" => $e->getMessage()]);
    }

} else {

    echo json_encode(["error" => "Invalid request method"]);
    exit;
}
?>
