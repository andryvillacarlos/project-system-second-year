<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('../connect.php'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST["id"], $_POST["fName"], $_POST["lName"], $_POST["gender"], $_POST["address"])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit;
    }

    $id = $_POST["id"];
    $fName = $_POST["fName"];
    $lName = $_POST["lName"];
    $gender = $_POST["gender"];
    $address = $_POST["address"];

    $uploadDir = "uploads/profile_images/";
    $profileImagePath = null;

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename(str_replace(" ", "_", $_FILES["profile_image"]["name"])); 
        $targetFilePath = $uploadDir . time() . "_" . $fileName;

        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileType, $allowedTypes)) {
            echo json_encode(["status" => "error", "message" => "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed."]);
            exit;
        }

        if (!move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFilePath)) {
            echo json_encode(["status" => "error", "message" => "Failed to move uploaded file"]);
            exit;
        }

        $profileImagePath = $targetFilePath;
    }

    if ($profileImagePath) {
        $stmt = $connection->prepare("UPDATE user_account_tbl SET firstname = ?, lastname = ?, gender = ?, address = ?, profile_image = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $fName, $lName, $gender, $address, $profileImagePath, $id);
    } else {
        $stmt = $connection->prepare("UPDATE user_account_tbl SET firstname = ?, lastname = ?, gender = ?, address = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $fName, $lName, $gender, $address, $id);
    }

    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "SQL Prepare failed: " . $connection->error]);
        exit;
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $connection->close();
}
?>
