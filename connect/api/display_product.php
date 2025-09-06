<?php 
include "../connect.php";

header("Content-Type: application/json"); 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");


error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
   
    $stmt = $connection->prepare("SELECT * FROM product_tbl");

    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "SQL Error: " . $connection->error]);
        exit;
    }

    $stmt->execute();
    
   
    $result = $stmt->get_result();

 
    if ($result->num_rows > 0) {
        $products = [];

        while ($row = $result->fetch_assoc()) {
            $products[] = [
                "id" => $row["id"],
                "image" => $row['product_image'],
                "name" => $row["product_name"],
                "brand" => $row["product_brand_name"],
                "processor" => $row["product_processor"],
                "ram" => $row["product_ram"],
                "storage" => $row["product_storage"],
                "price" => $row["product_price"],
                "quantity" => $row["product_quantity"],
                "display" => $row["product_display"],
                "opSystem" => $row["product_opSystem"],
                "graphics" => $row["product_graphics"]
            ];
        }

     
        echo json_encode(["status" => "success", "products" => $products]);
    } else {
        echo json_encode(["status" => "error", "message" => "No products found"]);
    }


    $stmt->close();
}


$connection->close();
?>
