<?php 
include "../connect.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data || !isset($data["name"])) {
        echo json_encode(["error" => "Invalid JSON input", "received" => $data]);
        exit;
    }

    $user = $data["name"];


    $stmt = $connection->prepare("
        SELECT 
            c.product_name,
            c.product_image,
            u.address,
            c.price
        FROM cart_tbl c
        JOIN user_account_tbl u ON LOWER(c.customer_name) = LOWER(CONCAT(u.firstname, ' ', u.lastname))
        WHERE LOWER(c.customer_name) = LOWER(?)
    ");

    if (!$stmt) {
        echo json_encode(["error" => "SQL prepare failed", "sql_error" => $connection->error]);
        exit;
    }

    $stmt->bind_param("s", $user);
    if (!$stmt->execute()) {
        echo json_encode(["error" => "SQL execute failed", "sql_error" => $stmt->error]);
        exit;
    }

    $result = $stmt->get_result();
    

    $response = [
        "total_items" => 0,
        "total_price" => 0.0,
        "address" => "No address found",
        "products" => []
    ];

    while ($row = $result->fetch_assoc()) {
        $response["total_items"] += 1; 
        $response["total_price"] += floatval($row["price"]); 
        $response["address"] = $row["address"] ?? "No address found"; // Set address

 
        $response["products"][] = [
            "product_name" => $row["product_name"],
            "product_image" => $row["product_image"]
        ];
    }

    $stmt->close();

    echo json_encode($response);
    exit;
} else {
    echo json_encode(["error" => "Invalid request method"]);
    exit;
}
?>
