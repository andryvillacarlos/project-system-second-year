<?php 

include "../connect.php";

header("Content-Type: application/json"); 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure the request method is GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    // Check if the user ID is passed
    if (!isset($_GET['id'])) {
        echo json_encode(["status" => "Failed", "message" => "Missing userId parameter"]);
        exit;
    }

    $user_id = $_GET['id'];

    // Validate that the user_id is a number
    if (!is_numeric($user_id)) {
        echo json_encode(["status" => "Failed", "message" => "Invalid userId"]);
        exit;
    }

    // Prepare SQL query
    $stmt = $connection->prepare("SELECT id, firstname, lastname, date_of_birth, gender, address, profile_image FROM user_account_tbl WHERE id = ?");
    if ($stmt === false) {
        echo json_encode(["status" => "Failed", "message" => "SQL preparation failed"]);
        exit;
    }

    // Bind the user_id parameter to the SQL query
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the query was successful
    if ($result === false) {
        echo json_encode(["status" => "Failed", "message" => "SQL execution failed"]);
        exit;
    }

    // Check if the user was found
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Create an array of user information to send in the response
        $user_info = [
            "user_id" => $row['id'],
            "user_fName" => $row['firstname'],
            "user_lName" => $row['lastname'],
            "date_birth" => $row['date_of_birth'],
            "gender" => $row["gender"],
            "address" => $row["address"],
            "profile_image" => $row["profile_image"]
        ];

        // Return success and the user data in JSON format
        echo json_encode(["status" => "success", "user_info" => $user_info]);
    } else {
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }

    // Close the statement
    $stmt->close();
}

?>
