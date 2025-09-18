<?php
include 'connection.php';
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['orderid']) && isset($_POST['status'])) {
    $orderid = intval($_POST['orderid']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    
    $sql = "UPDATE orders SET status = '$status' WHERE orderid = $orderid";

    if (mysqli_query($conn, $sql)) {
       
        header("location:admin_ordered.php");
        exit();
    } else {
        echo "Error updating order: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>