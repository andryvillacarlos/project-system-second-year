<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json"); 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!isset($_FILES['productImage']) || $_FILES['productImage']['error'] != UPLOAD_ERR_OK) {
        echo json_encode(["status" => "error", "message" => "File upload failed"]);
        exit;
    }

    try {
    $product_graphics = $_POST["graphics"] ?? "";
    $product_display = $_POST["display"] ?? "";
    $product_op = $_POST["opSystem"] ?? "";
    $product_model = $_POST["product"] ?? "";
    $brand_name = $_POST["brand_name"] ?? "";
    $processor = $_POST["processor"] ?? ""; 
    $ram = $_POST["ram"] ?? "";
    $storage = $_POST["storage"] ?? "";
    $price = isset($_POST["price"]) ? floatval($_POST["price"]) : 0.00;
    $quantity = isset($_POST["quantity"]) ? intval($_POST["quantity"]) : 0; 


    $uploadDir = "uploads/";

    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = basename(str_replace(" ", "_", $_FILES["productImage"]["name"])); 
    $targetFilePath = $uploadDir . time() . "_" . $fileName;


    if (move_uploaded_file($_FILES["productImage"]["tmp_name"], $targetFilePath)) {
        
        $stmt = $connection->prepare("INSERT INTO product_tbl 
            (product_image, product_name, product_brand_name, product_processor, product_ram, product_storage, product_price, product_quantity,product_display,product_opSystem,product_graphics) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            echo json_encode(["status" => "error", "message" => "SQL Prepare failed: " . $connection->error]);
            exit;
        }


        $stmt->bind_param("ssssssdisss", $targetFilePath, $product_model, $brand_name, $processor, $ram, $storage, $price, $quantity,$product_display,$product_op,$product_graphics);

     
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Product added successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to move uploaded file"]);
    }

    $connection->close();
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Exception: " . $e->getMessage()]);
    }

   
}
?>
