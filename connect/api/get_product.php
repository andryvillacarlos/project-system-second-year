<?php 
include "../connect.php";

header("Content-Type: application/json"); 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");


error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (!isset($_GET['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing product ID"]);
        exit;
    }

    $productId = intval($_GET['id']); 


    $stmt = $connection->prepare("SELECT * FROM product_tbl WHERE id = ?");
    
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "SQL Error: " . $connection->error]);
        exit;
    }

    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $product = [
            "id" => $row["id"],
            "image" => $row['product_image'],
            "name" => $row["product_name"],
            "brand" => $row["product_brand_name"],
            "processor" => $row["product_processor"],
            "ram" => $row["product_ram"],
            "storage" => $row["product_storage"],
            "price" => $row["product_price"],
            "quantity" => $row["product_quantity"]
        ];

        echo json_encode(["status" => "success", "product" => $product]);
    } else {
        echo json_encode(["status" => "error", "message" => "Product not found"]);
    }

    $stmt->close();
}

$connection->close();
?>
