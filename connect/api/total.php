<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php'); 

function getRowCount($conn, $tableName) {
    $query = "SELECT COUNT(*) AS row_count FROM $tableName";
    $result = $conn->query($query);
    return $result ? $result->fetch_assoc()['row_count'] : 0;
}

function getTotalStocks($conn, $tableName){
    $query = "SELECT SUM(product_quantity) AS total_quantity FROM $tableName";
    $result = $conn->query($query);
    $row = $result ? $result->fetch_assoc() : [];
    return $row['total_quantity'] ?? 0;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    try {
        $total_order = getRowCount($connection, 'orders_tbl');
        $total_stock = getTotalStocks($connection,'product_tbl');
        $total_users = getRowCount($connection, 'user_account_tbl');

        echo json_encode([
            "status" => "success",
            "total_orders" => $total_order,
            "total_product" => $total_stock,
            "total_users" => $total_users  
        ]);
    } catch (Exception $e) {
        echo json_encode(["status" => "fail", "message" => $e->getMessage()]);
    }
}

?>
