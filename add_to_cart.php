<?php
include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $customer_id = $_SESSION['id']; // Assuming customer ID is stored in the session

    // Check if the product is already in the cart
    $check_sql = "SELECT * FROM cart WHERE userid = $customer_id AND productid = $product_id";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Product already in cart, update quantity
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE userid = $customer_id AND productid = $product_id";
        if (mysqli_query($conn, $update_sql)) {
            echo "<div class='success'>Product quantity updated in cart!</div>";
        } else {
            echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        // Product not in cart, insert new record
        $insert_sql = "INSERT INTO cart (userid, productid, quantity) VALUES ($customer_id, $product_id, $quantity)";
        if (mysqli_query($conn, $insert_sql)) {
            echo "<div class='success'>Product added to cart!</div>";
        } else {
            echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
