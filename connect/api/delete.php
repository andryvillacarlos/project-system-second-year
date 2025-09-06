
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $data = json_decode(file_get_contents("php://input"), true);

    if(!$data){
        echo json_encode(["status" => "Error"]);
        exit;
    }
    
    $name = $data["name"];

    $stmt = $connection -> prepare("DELETE FROM cart_tbl WHERE customer_name = ?");
    $stmt -> bind_param("s",$name);

    if($stmt -> execute()){
        echo json_encode(["status" => "success"]);
    }

    $stmt -> close();
    $connection -> close();
}


?>