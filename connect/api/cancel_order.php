<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');

if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(!isset($_GET["order_id"])){
        echo json_encode(["status" => "Failed", "message" => "Id has not isset"]);
        exit;
    }
    $status = "Cancel";
    $id = $_GET["order_id"];

    try{

      $stmt = $connection -> prepare("UPDATE orders_tbl SET status = ? WHERE order_id = ?");
    $stmt -> bind_param("si",$status,$id);
    if($stmt -> execute()){
        echo json_encode(["status" => "Success", "message" => "order cancel"]);
    }else{
        echo json_encode(["status" => "Failed", "message" => "Failed to cancel order"]);
    }
     
    }catch(Exception $e){
       echo json_encode(["status" => "failed", "message" => $e -> getMessage()]); 
    }
      

    $stmt -> close();
    $connection -> close();
  
}

?>