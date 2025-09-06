<?php 
include "../connect.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");


if($_SERVER["REQUEST_METHOD"] == "POST"){
        $data = json_decode(file_get_contents("php://input"),true);

        $cartId = $data["product_id"];
        $userName = $data["username"];

        $stmt = $connection -> prepare("DELETE FROM cart_tbl WHERE cart_id = ? AND customer_name = ?");
        $stmt -> bind_param("is",$cartId,$userName);
        
        if(  $stmt -> execute()){
            echo json_encode(["status" => "success"]);
        }else{
            echo json_encode(["status" => "failed"]);
        }

        $stmt -> close();
        $connection -> close();
}


?>