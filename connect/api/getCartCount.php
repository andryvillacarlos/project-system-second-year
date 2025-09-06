<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include('../connect.php'); 

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $customer_name = $_GET['userName'] ?? 'Guest'; 

    $count_stmt = $connection->prepare("SELECT COUNT(*) as total FROM cart_tbl WHERE customer_name = ?");
    $count_stmt->bind_param("s", $customer_name);
    $count_stmt->execute();
    $result = $count_stmt->get_result();
    $row = $result->fetch_assoc();
    $total_items = isset($row["total"]) ? intval($row["total"]) : 0; 

    $count_stmt->close();
    $connection->close();

    echo json_encode(["total_items" => $total_items]); 
    exit();
}


echo json_encode(["error" => "Invalid request"]);
exit();
?>
