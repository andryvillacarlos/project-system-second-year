<?php
include_once("connect.php");

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM product_tbl WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param('i', $delete_id); 
    $stmt->execute();

 
    if ($stmt->affected_rows > 0) {
        echo "success";
    } else {
        echo "failed";
    }

    $stmt->close();
    $connection->close();
}
?>
