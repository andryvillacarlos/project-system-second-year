<?php 

include "../connect.php";

header("Content-Type: application/json"); 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if($_SERVER["REQUEST_METHOD"] == "GET"){
   
   try{
    $stmt = $connection -> prepare("SELECT * FROM orders_tbl");
   
    if($stmt -> execute()){
        $result = $stmt -> get_result();
        $orders = [];

        while($row = $result -> fetch_assoc()){
            $orders[] = $row;
        }

        echo json_encode(["status" => "success", "data" => $orders]);
    }else {
        
        echo json_encode(["status" => "failed", "data" => $orders]);
    }


   }catch(Exception $e){
     json_encode(["status" => $e.get_message()]);
   }
}

?>