<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');

if($_SERVER["REQUEST_METHOD"] === "GET"){

   $users = [];
 try {
    $stmt = $connection -> prepare("SELECT * FROM user_account_tbl");
    if($stmt -> execute()){
        $result = $stmt -> get_result();

        while($row = $result -> fetch_assoc()){
            $users[] = $row;
        }

        echo json_encode(["status" => "success", "data" => $users]);
  
    }else{
        echo json_encode(["status" => "error", "message" => "Failed to execute"]);
    }
 } catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e -> getMessage()]);
 }

}


?>