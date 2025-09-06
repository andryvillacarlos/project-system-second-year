<?php
include('connect.php');
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $json_data = file_get_contents("php://input");
        $data = json_decode($json_data, true);

        if (!$data) {
            die("Error");
        }
    
        $first_name = $data['firstName'];
        $last_name = $data['lastName'];
        $date_birth = $data['dateBirth'];
        $gender = $data['gender'];
        $email = $data['email'];
        $password = $data['pass'];
        $address = $data['address'];

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $connection->prepare("INSERT INTO user_account_tbl(firstname, lastname, date_of_birth, gender, email, password, address) VALUES (?, ?, ?, ?, ?, ?,?)");
        $stmt->bind_param("sssssss", $first_name, $last_name, $date_birth, $gender, $email, $hashed_password,$address);

        echo trim($stmt->execute() ? "Success" : "Failed");

        $stmt->close();
        $connection->close();
}
