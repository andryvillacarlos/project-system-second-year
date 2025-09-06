<?php 
session_start();
include('connect.php');
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    if (!$data) {
        echo "Failed";
    }
      
    $email = trim($data['email']);
    $password = $data['pass'];
    
    $stmt = $connection->prepare("SELECT id, password FROM admin_account WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
         $hash_pass = $row['password'];
       
        if ($password === $hash_pass) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['role'] = "Admin";
                echo "Admin";
                exit();
        } else {
            echo "Password incorrect";
            exit();
        }
    }

    $stmt -> close();


    $stmt = $connection->prepare("SELECT id, password, firstname,lastname FROM user_account_tbl WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $hash_pass = $row['password'];
          if (password_verify($password, $hash_pass)) {
             $_SESSION['name'] = $row['firstname'] . " " . $row['lastname'];
             $_SESSION['user_id'] = $row['id'];
            echo "User";
        } else {
            echo "Password incorrect";
        }
    }
   
    $stmt->close();
    $connection->close();
}

