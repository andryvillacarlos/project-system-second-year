<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $data = json_decode(file_get_contents("php://input"),true);

    if(!isset($data["order_id"]) || !isset($data["status"]) || !isset($data["formatted"])){
        echo json_encode(["status" => "Failed", "message" => "order_id or status are not set kwahok"]);
        exit;
    }

    $order_id = $data["order_id"];
    $newStatus = $data["status"];
    $formatted = $data["formatted"];

    try{
      
        $stmt = $connection -> prepare("UPDATE orders_tbl SET status = ? WHERE order_id = ?");
        $stmt -> bind_param("si", $newStatus, $order_id);

        if($stmt -> execute()){
            echo json_encode(["status" => "success", "message" => "Well done bro"]);
        }
        
    }catch(Exception $e){
        echo json_encode(["status" => "Failed", "message" => $e -> getMessage()]);
    }


    if ($newStatus === "Delivered") {


        $itemStmt = $connection->prepare("SELECT total_items FROM orders_tbl WHERE order_id = ?");
        $itemStmt->bind_param("i", $order_id);
        $itemStmt->execute();
        $itemStmt->bind_result($total_items);
        $itemStmt->fetch();
        $itemStmt->close();
    

        $insertStmt = $connection->prepare("INSERT INTO total_sales_tbl (total_items, month) VALUES (?, ?)");
        $insertStmt->bind_param("is", $total_items, $formatted);
        $insertStmt->execute();
        $insertStmt->close();
    }
    
    

    }
    
    

?>

