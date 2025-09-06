<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST["product_id"] ?? "";
    $product_model = $_POST["product"] ?? "";
    $brand_name = $_POST["brand_name"] ?? "";
    $processor = $_POST["processor"] ?? ""; 
    $ram = $_POST["ram"] ?? "";
    $storage = $_POST["storage"] ?? "";
    $price = isset($_POST["price"]) ? floatval($_POST["price"]) : 0.00; 
    $quantity = isset($_POST["quantity"]) ? intval($_POST["quantity"]) : 0; 
    $product_graphics = $_POST["graphics"] ?? "";
    $product_display = $_POST["display"] ?? "";
    $product_op = $_POST["opSystem"] ?? "";

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageUploaded = isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK;
    $imagePath = "";

    if ($imageUploaded) {
        $fileName = basename(str_replace(" ", "_", $_FILES["productImage"]["name"]));
        $imagePath = $uploadDir . time() . "_" . $fileName;

        if (!move_uploaded_file($_FILES["productImage"]["tmp_name"], $imagePath)) {
            echo json_encode(["status" => "error", "message" => "Failed to move uploaded file"]);
            exit;
        }
    }


    if ($imageUploaded) {
        $query = "UPDATE product_tbl SET 
            product_image = ?, 
            product_name = ?, 
            product_brand_name = ?, 
            product_processor = ?, 
            product_ram = ?, 
            product_storage = ?, 
            product_price = ?, 
            product_quantity = ?,
            product_display = ?,
            product_opSystem = ?,
            product_graphics = ?
            WHERE id = ?";
        $stmt = $connection->prepare($query);
        if (!$stmt) {
            echo json_encode(["status" => "error", "message" => "SQL Prepare failed: " . $connection->error]);
            exit;
        }
        $stmt->bind_param("ssssssdisssi", $imagePath, $product_model, $brand_name, $processor, $ram, $storage, $price, $quantity, $product_display, $product_op, $product_graphics, $product_id);
    } else {
        $query = "UPDATE product_tbl SET 
            product_name = ?, 
            product_brand_name = ?, 
            product_processor = ?, 
            product_ram = ?, 
            product_storage = ?, 
            product_price = ?, 
            product_quantity = ?,
            product_display = ?,
            product_opSystem = ?,
            product_graphics = ?
            WHERE id = ?";
        $stmt = $connection->prepare($query);
        if (!$stmt) {
            echo json_encode(["status" => "error", "message" => "SQL Prepare failed: " . $connection->error]);
            exit;
        }
        $stmt->bind_param("sssssdisssi", $product_model, $brand_name, $processor, $ram, $storage, $price, $quantity, $product_display, $product_op, $product_graphics, $product_id);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $connection->close();
}
?>
