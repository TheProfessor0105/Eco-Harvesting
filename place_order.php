<?php

include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id']; 
    $quantity = $_POST['quantity'];    

   
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();

        $farmerid = $product['farmerid'];  
        $price_per_unit = $product['price']; 
        $order_price = $price_per_unit * $quantity;
        $customerid = $_SESSION['id'];   

       
        $insert_query = "INSERT INTO orders (farmerid, customerid, quantity, order_price, status) 
                         VALUES ($farmerid, $customerid, $quantity, $order_price, 'Pending')";

        if ($conn->query($insert_query) === TRUE) {
            echo "<div class='success'>Order placed successfully!</div>";
        } else {
            echo "<div class='error'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='error'>Product not found!</div>";
    }
}
?>